<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsMasyarakat
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isMasyarakat()) {
            abort(403, 'Akses ditolak. Hanya masyarakat yang diizinkan.');
        }

        return $next($request);
    }
}
