@extends('layouts.app')

@section('title', 'Profil Saya · NETMONITOR')

@section('styles')
<style>
    .profile-page {
        width: 100%;
        max-width: 1320px;
        margin: 0 auto;
        color: #10295c;
    }

    .profile-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 28px;
        margin-bottom: 22px;
        border: 1px solid #c7dcff;
        border-radius: 20px;
        background:
            radial-gradient(circle at 92% 15%, rgba(76, 145, 255, .22), transparent 30%),
            linear-gradient(115deg, rgba(255,255,255,.98), rgba(222,236,255,.96));
        box-shadow: 0 12px 30px rgba(35, 91, 165, .07);
    }

    .profile-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #4778bd;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .profile-eyebrow::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #2878f0;
        box-shadow: 0 0 0 4px rgba(40,120,240,.12);
    }

    .profile-hero h1 {
        margin: 0 0 8px;
        color: #10295c;
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.035em;
    }

    .profile-hero p {
        max-width: 720px;
        margin: 0;
        color: #617da8;
        font-size: 13px;
        line-height: 1.7;
    }

    .profile-date {
        flex-shrink: 0;
        padding: 11px 15px;
        border: 1px solid rgba(255,255,255,.9);
        border-radius: 12px;
        background: rgba(255,255,255,.82);
        color: #315b94;
        font-size: 11px;
        font-weight: 700;
        box-shadow: 0 5px 16px rgba(32,88,160,.06);
    }

    .profile-alert {
        padding: 13px 16px;
        margin-bottom: 18px;
        border: 1px solid;
        border-radius: 12px;
        font-size: 12px;
        line-height: 1.6;
    }

    .profile-alert-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .profile-alert-error {
        color: #991b1b;
        background: #fff1f2;
        border-color: #fecdd3;
    }

    .profile-alert ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }

    .profile-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(300px, .85fr);
        gap: 20px;
        align-items: start;
    }

    .profile-card {
        min-width: 0;
        overflow: hidden;
        margin-bottom: 20px;
        border: 1px solid #d5e3f8;
        border-radius: 18px;
        background: rgba(255,255,255,.94);
        box-shadow: 0 12px 30px rgba(35, 91, 165, .065);
    }

    .profile-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 20px 22px;
        border-bottom: 1px solid #e7effb;
        background: linear-gradient(110deg, #fff, #f4f8ff);
    }

    .profile-card-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 42px;
        height: 42px;
        border: 1px solid #d4e4ff;
        border-radius: 13px;
        background: #eaf2ff;
        color: #1769e8;
        font-size: 18px;
        font-weight: 800;
    }

    .profile-card-header h2 {
        margin: 0 0 4px;
        color: #10295c;
        font-size: 16px;
        font-weight: 800;
    }

    .profile-card-header p {
        margin: 0;
        color: #7186a8;
        font-size: 11px;
        line-height: 1.6;
    }

    .profile-card-body {
        padding: 22px;
    }

    .profile-field {
        margin-bottom: 18px;
    }

    .profile-field:last-of-type {
        margin-bottom: 0;
    }

    .profile-field label {
        display: block;
        margin-bottom: 8px;
        color: #213e6a;
        font-size: 12px;
        font-weight: 800;
    }

    .profile-field input {
        display: block;
        width: 100%;
        min-height: 45px;
        padding: 0 13px;
        border: 1px solid #d3e0f2;
        border-radius: 11px;
        background: #fbfdff;
        color: #183967;
        font: inherit;
        font-size: 12px;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .profile-field input:focus {
        border-color: #3984f6;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(39,117,238,.11);
    }

    .profile-field input.is-invalid {
        border-color: #e76a76;
        background: #fffafa;
    }

    .profile-error {
        margin-top: 6px;
        color: #c53030;
        font-size: 10px;
        line-height: 1.5;
    }

    .profile-help {
        display: block;
        margin-top: 8px;
        color: #7186a8;
        font-size: 10px;
        line-height: 1.7;
    }

    .profile-help::before {
        content: "ⓘ";
        margin-right: 6px;
        color: #2878f0;
        font-weight: 800;
    }

    .profile-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding-top: 17px;
        margin-top: 20px;
        border-top: 1px solid #eaf0fa;
    }

    .profile-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 19px;
        border: 1px solid #1769e8;
        border-radius: 11px;
        background: linear-gradient(135deg, #3284ff, #145ed5);
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(23,105,232,.2);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .profile-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 11px 22px rgba(23,105,232,.27);
    }

    .profile-save-danger {
        border-color: #0e5fd6;
        background: linear-gradient(135deg, #2878f0, #0d55c6);
    }

    .profile-user {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 17px;
        margin-bottom: 16px;
        border: 1px solid #dbe8fb;
        border-radius: 14px;
        background: linear-gradient(145deg, #f8fbff, #eef5ff);
    }

    .profile-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 52px;
        width: 52px;
        height: 52px;
        border: 1px solid #c9dcf7;
        border-radius: 15px;
        background: linear-gradient(145deg, #ffffff, #cfe3ff);
        color: #1557b8;
        font-size: 20px;
        font-weight: 800;
        box-shadow: 0 6px 16px rgba(31, 99, 190, .12);
    }

    .profile-user-copy {
        min-width: 0;
    }

    .profile-user-copy strong {
        display: block;
        overflow: hidden;
        color: #173968;
        font-size: 14px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .profile-user-copy span {
        display: block;
        overflow: hidden;
        margin-top: 4px;
        color: #6f86a8;
        font-size: 11px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .profile-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .profile-info-item {
        min-width: 0;
        padding: 15px;
        border: 1px solid #e0eaf8;
        border-radius: 13px;
        background: linear-gradient(145deg, #fbfdff, #f3f7ff);
    }

    .profile-info-label {
        margin-bottom: 7px;
        color: #7186a8;
        font-size: 10px;
        line-height: 1.5;
    }

    .profile-info-value {
        color: #173968;
        font-size: 13px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .profile-info-value-small {
        font-size: 11px;
    }

    .profile-note {
        padding: 15px;
        margin-top: 16px;
        border: 1px solid #dbe8fb;
        border-radius: 13px;
        background: #f5f9ff;
        color: #58769f;
        font-size: 11px;
        line-height: 1.75;
    }

    .profile-note strong {
        color: #214b83;
    }

    @media (max-width: 1000px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .profile-hero {
            align-items: flex-start;
            flex-direction: column;
            padding: 21px;
        }

        .profile-card-header,
        .profile-card-body {
            padding: 17px;
        }

        .profile-info-grid {
            grid-template-columns: 1fr;
        }

        .profile-actions {
            justify-content: stretch;
        }

        .profile-save {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .profile-field input,
        .profile-save {
            transition: none;
        }
    }
</style>
@endsection

@section('content')
<div class="profile-page">
    <header class="profile-hero">
        <div>
            <div class="profile-eyebrow">Profil Akun</div>
            <h1>Profil Saya</h1>
            <p>Kelola nama, email, dan password akun NETMONITOR Anda. Perubahan email akan mengubah email yang dipakai untuk login dan menerima kode OTP.</p>
        </div>
        <div class="profile-date">{{ now()->translatedFormat('d F Y') }}</div>
    </header>

    @if (session('success'))
        <div class="profile-alert profile-alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="profile-alert profile-alert-error" role="alert">
            <strong>Perubahan gagal disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profile-layout">
        <div>
            <section class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-icon" aria-hidden="true">☺</div>
                    <div>
                        <h2>Informasi Profil</h2>
                        <p>Ubah nama dan email akun. Password saat ini diperlukan untuk konfirmasi.</p>
                    </div>
                </div>

                <div class="profile-card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="profile-field">
                            <label for="name">Nama Lengkap</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                autocomplete="name"
                                class="@error('name') is-invalid @enderror"
                                required
                            >
                            @error('name')
                                <div class="profile-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="profile-field">
                            <label for="email">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                autocomplete="email"
                                class="@error('email') is-invalid @enderror"
                                required
                            >
                            <small class="profile-help">Email ini dipakai untuk login dan pengiriman kode OTP reset password.</small>
                            @error('email')
                                <div class="profile-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="profile-field">
                            <label for="account_current_password">Password Saat Ini</label>
                            <input
                                type="password"
                                id="account_current_password"
                                name="account_current_password"
                                placeholder="Masukkan password saat ini"
                                autocomplete="current-password"
                                class="@error('account_current_password') is-invalid @enderror"
                                required
                            >
                            @error('account_current_password')
                                <div class="profile-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="profile-actions">
                            <button type="submit" class="profile-save">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-icon" aria-hidden="true">••</div>
                    <div>
                        <h2>Keamanan Akun</h2>
                        <p>Ganti password akun. Gunakan minimal 8 karakter dan jangan bagikan ke orang lain.</p>
                    </div>
                </div>

                <div class="profile-card-body">
                    <form method="POST" action="{{ route('profile.password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="profile-field">
                            <label for="current_password">Password Saat Ini</label>
                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                placeholder="Masukkan password saat ini"
                                autocomplete="current-password"
                                class="@error('current_password') is-invalid @enderror"
                                required
                            >
                            @error('current_password')
                                <div class="profile-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="profile-field">
                            <label for="password">Password Baru</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                class="@error('password') is-invalid @enderror"
                                required
                            >
                            @error('password')
                                <div class="profile-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="profile-field">
                            <label for="password_confirmation">Ulangi Password Baru</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password baru"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <div class="profile-actions">
                            <button type="submit" class="profile-save profile-save-danger">Ubah Password</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <div>
            <section class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-card-icon" aria-hidden="true">⌘</div>
                    <div>
                        <h2>Ringkasan Akun</h2>
                        <p>Informasi akun yang sedang digunakan.</p>
                    </div>
                </div>

                <div class="profile-card-body">
                    <div class="profile-user">
                        <div class="profile-avatar" aria-hidden="true">
                            {{ strtoupper(substr($user->name ?: 'U', 0, 1)) }}
                        </div>
                        <div class="profile-user-copy">
                            <strong>{{ $user->name }}</strong>
                            <span>{{ $user->email }}</span>
                        </div>
                    </div>

                    <div class="profile-info-grid">
                        <div class="profile-info-item">
                            <div class="profile-info-label">Nama</div>
                            <div class="profile-info-value">{{ $user->name }}</div>
                        </div>

                        <div class="profile-info-item">
                            <div class="profile-info-label">Peran</div>
                            <div class="profile-info-value">{{ $roleLabel }}</div>
                        </div>

                        <div class="profile-info-item" style="grid-column:1 / -1;">
                            <div class="profile-info-label">Sekolah</div>
                            <div class="profile-info-value profile-info-value-small">
                                {{ $user->school?->nama_sekolah ?? 'Belum terhubung ke sekolah' }}
                            </div>
                        </div>

                        <div class="profile-info-item" style="grid-column:1 / -1;">
                            <div class="profile-info-label">Email Login</div>
                            <div class="profile-info-value profile-info-value-small">{{ $user->email }}</div>
                        </div>
                    </div>

                    <div class="profile-note">
                        <strong>Catatan:</strong> jika email diubah, gunakan email baru untuk login berikutnya. Kode OTP reset password juga akan dikirim ke email baru.
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
