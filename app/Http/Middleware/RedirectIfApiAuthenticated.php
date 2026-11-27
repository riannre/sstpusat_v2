<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfApiAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        
        if ($request->session()->has('user')) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}