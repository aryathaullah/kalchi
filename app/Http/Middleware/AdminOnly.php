<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * Hanya user dengan role 'admin' yang boleh lewat.
     * Dipakai SETELAH middleware 'auth', jadi user pasti sudah login.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
}
