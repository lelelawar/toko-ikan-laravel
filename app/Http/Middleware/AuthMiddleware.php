<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Jika tidak ada session user (belum login)
        if (!session()->has('user_id')) { 
            return redirect()->route('login');
        }

        return $next($request);
    }
}