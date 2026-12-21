<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    public function tampilkanFormLogin(): View|RedirectResponse|Response
    {
        // Jika pengguna sudah dalam kondisi login, arahkan sesuai peran hak aksesnya
        if (Auth::check()) {
            return Auth::user()->isPimpinan()
                ? redirect()->route('pimpinan.dashboard')
                : redirect()->route('admin.dashboard');
        }

        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function prosesLogin(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Nama pengguna (username) wajib diisi.',
            'password.required' => 'Kata sandi (password) wajib diisi.',
        ]);

        $ingatSaya = $request->boolean('remember');

        if (Auth::attempt($kredensial, $ingatSaya)) {
            // Regenerasi session ID untuk mencegah serangan session fixation
            $request->session()->regenerate();

            if (Auth::user()->isPimpinan()) {
                return redirect()->route('pimpinan.dashboard');
            }

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    public function prosesLogout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Anda telah berhasil keluar dari sesi administrator.');
    }
}
