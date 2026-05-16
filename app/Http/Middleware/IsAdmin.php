<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    // Cek apakah user sudah login DAN apakah dia admin
    if (auth()->check() && auth()->user()->is_admin) {
        return $next($request);
    }

    // Jika bukan admin, tendang ke halaman layanan warga dengan pesan error
    return redirect()->route('layanan.index')->with('error', 'Anda tidak memiliki akses ke halaman Admin!');
}
}
