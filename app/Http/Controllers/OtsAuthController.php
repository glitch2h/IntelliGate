<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class OtsAuthController extends Controller
{
    /**
     * Menampilkan halaman login OTS.
     */
    public function showLogin()
    {
        if (
            Auth::check() &&
            in_array(Auth::user()->role, ['admin', 'operator'])
        ) {
            return redirect()->route('ots.dashboard');
        }

        return view('ots.login');
    }

    /**
     * Memproses login OTS.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'username' => 'Username atau password tidak valid.',
            ]);
        }

        // Regenerasi session setelah login berhasil.
        $request->session()->regenerate();

        // Pastikan akun memiliki akses ke OTS.
        if (! in_array(Auth::user()->role, ['admin', 'operator'])) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'username' => 'Akun tidak memiliki akses ke OTS.',
            ]);
        }

        // Catat waktu aktivitas awal OTS.
        $request->session()->put(
            'ots_last_activity',
            now()->timestamp
        );

        return redirect()->route('ots.dashboard');
    }

    /**
     * Logout manual (route tetap tersedia, tombol tidak ditampilkan).
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('ots.login');
    }
}
