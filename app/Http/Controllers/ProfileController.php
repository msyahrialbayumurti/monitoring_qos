<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('school');

        return view('profile.index', [
            'user' => $user,
            'roleLabel' => $user->role === 'admin' ? 'Administrator' : 'Pengguna',
        ]);
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'account_current_password' => ['required', 'current_password'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'account_current_password.required' => 'Password saat ini wajib diisi.',
            'account_current_password.current_password' => 'Password saat ini salah.',
        ]);

        $oldEmail = $user->email;

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        if ($oldEmail !== $user->email) {
            DB::table('password_reset_tokens')
                ->where('email', $oldEmail)
                ->delete();
        }

        return redirect()
            ->route('profile.index')
            ->with('success', 'Informasi profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = $request->user();

        $user->password = $validated['password'];
        $user->save();

        DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->delete();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Password berhasil diubah. Gunakan password baru saat login berikutnya.');
    }
}
