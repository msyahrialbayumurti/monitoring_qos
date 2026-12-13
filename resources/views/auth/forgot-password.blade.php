@extends('layouts.auth')

@section('title', 'Lupa Password · NETMONITOR')

@section('content')
    <div class="auth-card">
        <span class="auth-card-badge">Reset password</span>

        <h2>Lupa password?</h2>
        <p class="auth-sub">
            Masukkan email akun NETMONITOR Anda. Kami akan mengirim kode OTP
            untuk membuat password baru.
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
                    <strong>Gagal mengirim kode OTP.</strong>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="auth-field">
                <label for="email">Email <span class="auth-required">*</span></label>
                <div class="auth-input-wrap">
                    <span class="auth-input-icon" aria-hidden="true">@</span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', session('password_reset_email')) }}"
                        placeholder="nama@sekolah.sch.id"
                        autocomplete="email"
                        class="@error('email') is-invalid @enderror"
                        required
                        autofocus
                    >
                </div>
                @error('email')
                    <div class="auth-error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="auth-submit">
                Kirim Kode OTP
                <span aria-hidden="true">→</span>
            </button>
        </form>

        <p class="auth-switch">
            Ingat password?
            <a href="{{ route('login') }}">Kembali masuk</a>
        </p>
    </div>
@endsection
