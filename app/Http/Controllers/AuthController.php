<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Map yang dipakai: "admin" atau "guru" (akun admin hanya lewat map admin, guru hanya lewat map guru)
        $sebagaiAdmin = $request->input('as') === 'admin';

        $user = User::where('email', $credentials['email'])->first();
        if ($user && Hash::check($credentials['password'], $user->password) && $user->isAdmin() !== $sebagaiAdmin) {
            $pesan = $sebagaiAdmin
                ? 'Akun ini bukan akun admin. Gunakan map "Login untuk Guru".'
                : 'Akun ini adalah akun admin. Gunakan map "Login untuk Admin".';

            return back()->withErrors(['email' => $pesan])->onlyInput('email', 'as');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email', 'as');
    }

    public function logout(Request $request)
    {
        $admin = Auth::user()?->isAdmin();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Admin kembali ke halaman login dengan map admin di depan (hanya sekali; setelah di-refresh map guru kembali di depan)
        return redirect()->route('login')->with('as', $admin ? 'admin' : null);
    }
}