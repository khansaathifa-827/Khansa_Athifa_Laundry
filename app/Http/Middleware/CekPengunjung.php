<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPengunjung
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan pengguna sudah login
        if (!session('login')) {
            return redirect()->route('login');
        }

        // Pastikan yang login adalah pengunjung
        if (session('role') !== 'Pengunjung') {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}