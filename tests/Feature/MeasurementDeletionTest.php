<?php

namespace Tests\Feature;

use App\Models\QosMeasurement;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class MeasurementDeletionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_history_delete_hides_only_history_and_keeps_raw_data(): void
    {
        $schoolA = $this->makeSchool('TEMP Delete A');
        $schoolB = $this->makeSchool('TEMP Delete B');
        $user = $this->makeUser($schoolA->id);

        $first = $this->makeMeasurement($schoolA);
        $second = $this->makeMeasurement($schoolA);
        $other = $this->makeMeasurement($schoolB);

        $this->actingAs($user)
            ->get(route('monitoring.history'))
            ->assertOk()
            ->assertSee('Hapus Semua')
            ->assertSee('history-checkbox', false);

        $this->actingAs($user)
            ->from(route('monitoring.history'))
            ->delete(route('monitoring.history.destroy'), [
                'ids' => [$first->id],
            ])
            ->assertRedirect(route('monitoring.history'));

        $this->assertDatabaseHas('qos_measurements', ['id' => $first->id]);
        $this->assertNotNull($first->fresh()->history_deleted_at);
        $this->assertNull($second->fresh()->history_deleted_at);
        $this->assertNull($other->fresh()->history_deleted_at);
        $this->assertDatabaseCount('notification_dismissals', 0);

        $this->actingAs($user)
            ->delete(route('monitoring.history.destroy'), [
                'delete_all' => 1,
                'school_id' => $schoolA->id,
            ])
            ->assertRedirect(route('monitoring.history', ['school_id' => $schoolA->id]));

        $this->assertDatabaseHas('qos_measurements', ['id' => $second->id]);
        $this->assertNotNull($second->fresh()->history_deleted_at);
        $this->assertNull($other->fresh()->history_deleted_at);
        $this->assertDatabaseCount('notification_dismissals', 0);
    }

    public function test_user_cannot_hide_another_school_history(): void
    {
        $school = $this->makeSchool('TEMP Delete Own');
        $otherSchool = $this->makeSchool('TEMP Delete Other');
        $user = $this->makeUser($school->id);

        $own = $this->makeMeasurement($school);
        $other = $this->makeMeasurement($otherSchool);

        $this->actingAs($user)
            ->delete(route('monitoring.history.destroy'), [
                'ids' => [$other->id],
            ])
            ->assertRedirect(route('monitoring.history'));

        $this->assertNull($other->fresh()->history_deleted_at);

        $this->actingAs($user)
            ->delete(route('monitoring.history.destroy'), [
                'ids' => [$own->id],
            ])
            ->assertRedirect(route('monitoring.history'));

        $this->assertNotNull($own->fresh()->history_deleted_at);
    }

    public function test_notification_delete_dismisses_only_notifications_and_keeps_measurements(): void
    {
        $school = $this->makeSchool('TEMP Delete Notification');
        $user = $this->makeUser($school->id);
        $measurement = $this->makeMeasurement($school);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Hapus Terpilih')
            ->assertSee('notification-checkbox', false);

        $this->actingAs($user)
            ->delete(route('notifications.destroy'), [
                'ids' => [$measurement->id],
            ])
            ->assertRedirect(route('notifications.index'));

        $this->assertDatabaseHas('qos_measurements', ['id' => $measurement->id]);
        $this->assertNull($measurement->fresh()->history_deleted_at);
        $this->assertDatabaseHas('notification_dismissals', [
            'user_id' => $user->id,
            'measurement_id' => $measurement->id,
        ]);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Belum ada data pengukuran untuk ditampilkan.');

        $this->actingAs($user)
            ->get(route('monitoring.history'))
            ->assertOk()
            ->assertSee('history-checkbox', false);
    }

    public function test_notification_delete_all_keeps_history_visible(): void
    {
        $school = $this->makeSchool('TEMP Delete All Notifications');
        $user = $this->makeUser($school->id);

        $first = $this->makeMeasurement($school);
        $second = $this->makeMeasurement($school);

        $this->actingAs($user)
            ->delete(route('notifications.destroy'), [
                'delete_all' => 1,
                'school_id' => $school->id,
            ])
            ->assertRedirect(route('notifications.index', ['school_id' => $school->id]));

        $this->assertDatabaseHas('qos_measurements', ['id' => $first->id]);
        $this->assertDatabaseHas('qos_measurements', ['id' => $second->id]);
        $this->assertNull($first->fresh()->history_deleted_at);
        $this->assertNull($second->fresh()->history_deleted_at);
        $this->assertDatabaseCount('notification_dismissals', 2);
    }

    public function test_user_cannot_dismiss_another_school_notification(): void
    {
        $school = $this->makeSchool('TEMP Dismiss Own');
        $otherSchool = $this->makeSchool('TEMP Dismiss Other');
        $user = $this->makeUser($school->id);
        $other = $this->makeMeasurement($otherSchool);

        $this->actingAs($user)
            ->delete(route('notifications.destroy'), [
                'ids' => [$other->id],
            ])
            ->assertRedirect(route('notifications.index'));

        $this->assertDatabaseHas('qos_measurements', ['id' => $other->id]);
        $this->assertDatabaseMissing('notification_dismissals', [
            'user_id' => $user->id,
            'measurement_id' => $other->id,
        ]);
    }

    private function makeSchool(string $name): School
    {
        return School::create([
            'nama_sekolah' => $name,
            'ip_target' => '192.168.1.1',
            'bandwidth' => 100,
            'paket_isp' => 'Test ISP',
            'status' => true,
        ]);
    }

    private function makeMeasurement(School $school): QosMeasurement
    {
        return QosMeasurement::create([
            'school_id' => $school->id,
            'throughput' => 10,
            'delay' => 20,
            'jitter' => 2,
            'packet_loss' => 0,
            'ping' => 15,
            'success' => true,
            'measured_at' => now(),
        ]);
    }

    private function makeUser(?int $schoolId = null): User
    {
        return User::create([
            'school_id' => $schoolId,
            'role' => 'user',
            'name' => 'Delete Test ' . Str::random(5),
            'email' => 'delete-test-' . Str::random(10) . '@example.test',
            'password' => 'password',
        ]);
    }
}
