<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('login')) {
            return redirect()->route('login');
        }

        if (!in_array(session('role'), ['Admin', 'Kasir', 'Owner'])) {
            return redirect('/')
                ->with('error', 'Anda tidak memiliki akses ke halaman Admin.');
        }

        return $next($request);
    }
}
