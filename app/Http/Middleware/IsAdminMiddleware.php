<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('user_id') || session('user_role') !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}