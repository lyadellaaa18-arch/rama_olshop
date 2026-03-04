<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Kalau belum login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Kalau sudah login tapi bukan admin
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
}
