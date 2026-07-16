<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Block 'user' role. Allow 'admin' and 'pimpinan'.
        if (! $request->user() || $request->user()->isUser()) {
            abort(403, 'Akses Ditolak. Halaman ini khusus Administrator/Pimpinan.');
        }

        return $next($request);
    }
}
