<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cek apakah role user sesuai
        if (Auth::user()->role !== $role) {
            // Jika bukan admin, redirect ke halaman yang sesuai
            if (Auth::user()->role === 'kasir') {
                return redirect('/kasir/dashboard');
            }
            // Jika role tidak dikenal atau customer
            abort(403, 'Unauthorized access. Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}