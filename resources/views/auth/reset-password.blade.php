@extends('layouts.auth')

@section('title', 'Verifikasi OTP · NETMONITOR')

@section('content')
    <div class="auth-card">
        <span class="auth-card-badge">Verifikasi OTP</span>

        <h2>Masukkan kode OTP</h2>
        <p class="auth-sub">
            Kode 6 digit sudah dikirim ke <strong>{{ $email }}</strong>.
            Periksa inbox dan folder spam. Kode berlaku 10 menit.
        </p>

        @if (session('success'))
            <div class="auth-alert" style="border-color:#bbf7d0;background:#f0fdf4;color:#166534;">
                <span aria-hidden="true">✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="auth-alert" role="alert">
                <span aria-hidden="true">!</span>
                <div>
                    <strong>Reset password gagal.</strong>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('password.reset.otp') }}">
            @csrf

            <input type="hidden" name="email" value="{{ old('email', $email) }}">

            <div class="auth-field">
                <label for="otp">Kode OTP <span class="auth-required">*</span></label>
                <div class="auth-input-wrap">
                    <span class="auth-input-icon" aria-hidden="true">#</span>
                    <input
                        type="text"
                        id="otp"
                        name="otp"
                        value="{{ old('otp') }}"
                        placeholder="Contoh: 123456"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        maxlength="6"
                        autocomplete="one-time-code"
                        class="@error('otp') is-invalid @enderror"
                        required
                        autofocus
                    >
                </div>
                @error('otp')
                    <div class="auth-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password">Password baru <span class="auth-required">*</span></label>
                <div class="auth-input-wrap">
                    <span class="auth-input-icon" aria-hidden="true">••</span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        class="@error('password') is-invalid @enderror"
                        required
                    >
                </div>
                @error('password')
                    <div class="auth-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="auth-field">
                <label for="password_confirmation">Ulangi password baru <span class="auth-required">*</span></label>
                <div class="auth-input-wrap">
                    <span class="auth-input-icon" aria-hidden="true">••</span>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="auth-submit">
                Simpan Password Baru
                <span aria-hidden="true">→</span>
            </button>
        </form>

        <p class="auth-switch">
            Tidak menerima kode?
            <a href="{{ route('password.request') }}">Kirim ulang / ganti email</a>
        </p>
    </div>
@endsection
