<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response as LaravelResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mencegah browser menyimpan halaman di cache (termasuk "back-forward cache").
 *
 * Akibatnya, setelah logout atau setelah browser ditutup lalu dibuka lagi,
 * menekan tombol Back TIDAK akan menampilkan halaman lama (dashboard, kandidat, dll).
 * Browser dipaksa meminta ulang ke server -> middleware cek sesi -> diarahkan ke login.
 */
class NoCache
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 1) Header anti-cache
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        // 2) Khusus halaman HTML: sisipkan skrip kecil sebelum </head>.
        //    Di sebagian browser HP (terutama Safari/iOS) tombol Back memakai "bfcache"
        //    yang bisa menampilkan halaman lama walau header anti-cache sudah ada.
        //    Skrip ini memaksa halaman dimuat ulang kalau ia dipulihkan dari bfcache.
        if ($response instanceof LaravelResponse) {
            $tipe = (string) $response->headers->get('Content-Type', '');
            $isi  = $response->getContent();

            if (($tipe === '' || str_contains($tipe, 'text/html'))
                && is_string($isi)
                && str_contains($isi, '</head>')) {

                $skrip = '<script>window.addEventListener("pageshow",function(e){if(e.persisted){window.location.reload();}});</script>';

                $response->setContent(preg_replace('/<\/head>/i', $skrip . '</head>', $isi, 1));
            }
        }

        return $response;
    }
}