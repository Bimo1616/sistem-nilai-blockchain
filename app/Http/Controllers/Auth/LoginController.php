<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
            'status_pengguna' => 'Aktif',
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            return match ($user->role) {
                'Admin' => redirect()->route('admin.dashboard'),
                'Guru Mata Pelajaran' => redirect()->route('guru.dashboard'),
                'Kurikulum' => redirect()->route('kurikulum.dashboard'),
                'Kepala Sekolah' => redirect()->route('kepsek.dashboard'),
                'Wali Kelas' => redirect()->route('wali.dashboard'),
                'Siswa' => redirect()->route('siswa.dashboard'),
                default => redirect()->route('login'),
            };
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}