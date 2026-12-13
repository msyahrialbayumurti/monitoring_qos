<?php

namespace Tests\Feature;

use App\Mail\PasswordResetOtpMail;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class PasswordResetOtpTest extends TestCase
{
    use DatabaseTransactions;

    public function test_otp_is_sent_and_password_can_be_reset(): void
    {
        Mail::fake();

        [$user] = $this->makeUser();

        $sendResponse = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $sendResponse->assertRedirect(route('password.reset.form'));
        $sendResponse->assertSessionHas('success');

        $otp = null;

        Mail::assertSent(PasswordResetOtpMail::class, function (PasswordResetOtpMail $mail) use ($user, &$otp) {
            if (! $mail->hasTo($user->email)) {
                return false;
            }

            $otp = $mail->otp;

            return true;
        });

        $this->assertNotNull($otp);

        $storedToken = DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->value('token');

        $this->assertNotSame($otp, $storedToken);
        $this->assertTrue(Hash::check($otp, $storedToken));

        $resetResponse = $this->post(route('password.reset.otp'), [
            'email' => $user->email,
            'otp' => $otp,
            'password' => 'passwordBaru123',
            'password_confirmation' => 'passwordBaru123',
        ]);

        $resetResponse->assertRedirect(route('login'));
        $resetResponse->assertSessionHas('success');

        $this->assertTrue(Hash::check('passwordBaru123', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $user->email,
        ]);
    }

    public function test_invalid_otp_does_not_change_password(): void
    {
        Mail::fake();

        [$user] = $this->makeUser();

        $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response = $this->post(route('password.reset.otp'), [
            'email' => $user->email,
            'otp' => '000000',
            'password' => 'passwordBaru123',
            'password_confirmation' => 'passwordBaru123',
        ]);

        $response->assertSessionHasErrors('otp');
        $this->assertTrue(Hash::check('passwordLama123', $user->fresh()->password));
    }

    public function test_unknown_email_gets_generic_response_without_sending_email(): void
    {
        Mail::fake();

        $email = 'tidak-ada-'.Str::random(8).'@example.test';

        $response = $this->post(route('password.email'), [
            'email' => $email,
        ]);

        $response->assertRedirect(route('password.reset.form'));
        $response->assertSessionHas('success');
        $response->assertSessionHas('password_reset_email', $email);

        Mail::assertNothingSent();
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => $email,
        ]);
    }

    private function makeUser(): array
    {
        $school = School::create([
            'nama_sekolah' => 'TEMP OTP Test '.Str::random(5),
            'ip_target' => '192.168.1.1',
            'bandwidth' => 10,
            'paket_isp' => 'Test',
            'status' => true,
        ]);

        $user = User::create([
            'school_id' => $school->id,
            'role' => 'user',
            'name' => 'Pengguna OTP Test',
            'email' => 'otp-'.Str::random(8).'@example.test',
            'password' => 'passwordLama123',
        ]);

        return [$user, $school];
    }
}
