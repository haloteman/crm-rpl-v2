<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// mencatat kapan user terakhir membuka sebuah menu, supaya angka notifikasinya hilang
class TandaiMenuDilihat
{
    const MENU = [
        'pelanggan.index',
        'pesanan-masuk.index',
        'penugasan.index',
        'pemantauan.index',
        'proyek-saya.index',
        'pesanan.index',
        'notifikasi.index',
    ];

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $request->isMethod('GET') && $request->routeIs(...self::MENU)) {
            $meta = $user->meta ?? [];
            $meta['menu_dilihat'][$request->route()->getName()] = now()->toDateTimeString();
            $user->forceFill(['meta' => $meta])->saveQuietly();
        }

        return $next($request);
    }
}
