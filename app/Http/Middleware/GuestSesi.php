<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Kebalikan dari CekSesiSiswa / CekSesiAdmin.
 * Dipasang di halaman login: kalau yang membuka sudah login,
 * langsung diarahkan ke dashboard-nya (tidak perlu lihat form login lagi).
 *
 * Pemakaian di route:
 *   'guest.sesi:siswa'  -> untuk /login
 *   'guest.sesi:admin'  -> untuk /admin/login
 */
class GuestSesi
{
    public function handle(Request $request, Closure $next, string $peran = 'siswa'): Response
    {
        if ($peran === 'admin' && session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        if ($peran === 'siswa' && session()->has('siswa_id')) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}