<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetOtpMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class PasswordResetController extends Controller
{
    private const OTP_EXPIRES_MINUTES = 10;

    private const OTP_MAX_ATTEMPTS = 5;

    private const OTP_SEND_MAX_ATTEMPTS = 3;

    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $email = trim($validated['email']);
        $emailKey = Str::lower($email);
        $ip = $request->ip();

        $sendKey = 'password-reset-send:'.$emailKey.'|'.$ip;
        if (RateLimiter::tooManyAttempts($sendKey, self::OTP_SEND_MAX_ATTEMPTS)) {
            return back()
                ->withErrors([
                    'email' => 'Terlalu banyak permintaan OTP. Coba lagi dalam '
                        .RateLimiter::availableIn($sendKey).' detik.',
                ])
                ->onlyInput('email');
        }

        $resendKey = 'password-reset-resend:'.$emailKey.'|'.$ip;
        if (RateLimiter::tooManyAttempts($resendKey, 1)) {
            return back()
                ->withErrors([
                    'email' => 'Tunggu '.RateLimiter::availableIn($resendKey)
                        .' detik sebelum meminta kode OTP lagi.',
                ])
                ->onlyInput('email');
        }

        RateLimiter::hit($sendKey, 600);
        RateLimiter::hit($resendKey, 60);

        $user = User::where('email', $email)->first();

        if ($user) {
            $otp = (string) random_int(100000, 999999);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => Hash::make($otp),
                    'created_at' => now(),
                ]
            );

            try {
                Mail::to($user->email)->send(
                    new PasswordResetOtpMail(
                        $user->name ?: $user->email,
                        $otp,
                        self::OTP_EXPIRES_MINUTES
                    )
                );
            } catch (Throwable $exception) {
                DB::table('password_reset_tokens')
                    ->where('email', $user->email)
                    ->delete();

                report($exception);

                return back()
                    ->withErrors([
                        'email' => 'Email OTP gagal dikirim. Periksa konfigurasi email server.',
                    ])
                    ->onlyInput('email');
            }
        }

        $request->session()->put('password_reset_email', $email);

        return redirect()
            ->route('password.reset.form')
            ->with(
                'success',
                'Jika email terdaftar, kode OTP sudah dikirim. Periksa inbox dan folder spam.'
            );
    }

    public function showResetForm(Request $request): View|RedirectResponse
    {
        $email = (string) $request->session()->get('password_reset_email', '');

        if ($email === '') {
            return redirect()
                ->route('password.request')
                ->withErrors([
                    'email' => 'Masukkan email terlebih dahulu untuk meminta kode OTP.',
                ]);
        }

        return view('auth.reset-password', [
            'email' => $email,
        ]);
    }

    public function resetWithOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus 6 digit angka.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $email = trim($validated['email']);
        $emailKey = Str::lower($email);
        $verifyKey = 'password-reset-verify:'.$emailKey.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($verifyKey, self::OTP_MAX_ATTEMPTS)) {
            return back()
                ->withErrors([
                    'otp' => 'Terlalu banyak percobaan. Coba lagi dalam '
                        .RateLimiter::availableIn($verifyKey).' detik.',
                ])
                ->withInput($request->only('email'));
        }

        $reset = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (! $reset || ! $reset->created_at) {
            RateLimiter::hit($verifyKey, 300);

            return back()
                ->withErrors([
                    'otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.',
                ])
                ->withInput($request->only('email'));
        }

        $expiredAt = Carbon::parse($reset->created_at)
            ->addMinutes(self::OTP_EXPIRES_MINUTES);

        if (now()->greaterThan($expiredAt)) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            RateLimiter::hit($verifyKey, 300);

            return back()
                ->withErrors([
                    'otp' => 'Kode OTP sudah kedaluwarsa. Silakan minta kode baru.',
                ])
                ->withInput($request->only('email'));
        }

        if (! Hash::check($validated['otp'], $reset->token)) {
            RateLimiter::hit($verifyKey, 300);

            return back()
                ->withErrors([
                    'otp' => 'Kode OTP salah. Periksa kembali kode dari email.',
                ])
                ->withInput($request->only('email'));
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return back()
                ->withErrors([
                    'otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.',
                ])
                ->withInput($request->only('email'));
        }

        $user->password = $validated['password'];
        $user->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();
        RateLimiter::clear($verifyKey);
        $request->session()->forget('password_reset_email');

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Password berhasil direset. Silakan masuk dengan password baru.'
            );
    }
}
