<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekTemaMiddleware
{
    public function handle(Request $request, Closure $next, string $tema): Response
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role !== $tema) {
            abort(403, 'Akses ditolak! Akun Anda tidak berhak mengakses tema ' . str_replace('_', ' ', $tema) . '.');
        }

        return $next($request);
    }
}