<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_update_name_and_email_with_current_password(): void
    {
        $user = $this->makeUser('passwordLama123');
        $oldEmail = $user->email;
        $newEmail = 'baru-'.Str::random(8).'@example.test';

        DB::table('password_reset_tokens')->insert([
            'email' => $oldEmail,
            'token' => Hash::make('123456'),
            'created_at' => now(),
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => $newEmail,
            'account_current_password' => 'passwordLama123',
        ]);

        $response->assertRedirect(route('profile.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => $newEmail,
        ]);

        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $oldEmail,
        ]);
    }

    public function test_email_must_be_unique(): void
    {
        $user = $this->makeUser('passwordLama123');
        $other = $this->makeUser('passwordLain123');

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $other->email,
            'account_current_password' => 'passwordLama123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertSame($user->email, $user->fresh()->email);
    }

    public function test_user_can_change_password(): void
    {
        $user = $this->makeUser('passwordLama123');

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make('123456'),
            'created_at' => now(),
        ]);

        $response = $this->actingAs($user)->put(route('profile.password.update'), [
            'current_password' => 'passwordLama123',
            'password' => 'passwordBaru123',
            'password_confirmation' => 'passwordBaru123',
        ]);

        $response->assertRedirect(route('profile.index'));
        $response->assertSessionHas('success');

        $this->assertTrue(Hash::check('passwordBaru123', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $user->email,
        ]);
    }

    public function test_wrong_current_password_does_not_change_profile(): void
    {
        $user = $this->makeUser('passwordLama123');

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => $user->email,
            'account_current_password' => 'passwordSalah',
        ]);

        $response->assertSessionHasErrors('account_current_password');
        $this->assertSame($user->name, $user->fresh()->name);
    }

    private function makeUser(string $password): User
    {
        $school = School::create([
            'nama_sekolah' => 'TEMP Profil Test '.Str::random(5),
            'ip_target' => '192.168.1.1',
            'bandwidth' => 10,
            'paket_isp' => 'Test',
            'status' => true,
        ]);

        return User::create([
            'school_id' => $school->id,
            'role' => 'user',
            'name' => 'Pengguna Profil Test',
            'email' => 'profil-'.Str::random(8).'@example.test',
            'password' => $password,
        ]);
    }
}
