<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Bebaskan endpoint API publik dari verifikasi token CSRF agar simulasi peta selalu lancar
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);

        // Daftarkan alias middleware role untuk pengecekan hak akses admin / pimpinan
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Jika pengguna sudah dalam kondisi login dan mencoba mengakses rute login,
        // alihkan langsung ke Dashboard Eksekutif
        $middleware->redirectUsersTo(function () {
            $user = Auth::user();
            if ($user && $user->isPimpinan()) {
                return route('pimpinan.dashboard');
            }

            return route('admin.dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Jika token sesi sudah kedaluwarsa saat pengguna logout atau login, arahkan rapi tanpa layar 419
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419) {
                return null;
            }

            if ($request->is('logout')) {
                Auth::logout();
                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }

                return redirect()->route('beranda')->with('success', 'Sesi Anda telah berakhir.');
            }

            if ($request->is('login')) {
                return redirect()->route('login')
                    ->withInput($request->only('username'))
                    ->withErrors(['username' => 'Sesi halaman login telah diperbarui. Silakan klik Masuk kembali.']);
            }

            return null;
        });
    })->create();
