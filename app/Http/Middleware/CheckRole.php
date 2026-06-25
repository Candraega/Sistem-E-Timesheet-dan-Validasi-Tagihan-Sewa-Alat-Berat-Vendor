<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 1. Pastikan udah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. Ambil role user yang lagi login
        $userRole = Auth::user()->role;

        // 3. Tambahin 'developer' ke dalam daftar yang diizinkan (GOD MODE)
        $roles[] = 'developer';

        // 4. Kalau role user nggak ada di daftar yang diizinkan, tendang!
        if (!in_array($userRole, $roles)) {
            abort(403, 'Jalur Tikus Terdeteksi! Akses Ditolak.');
        }

        // 5. Lolos pemeriksaan, silakan masuk
        return $next($request);
    }
}