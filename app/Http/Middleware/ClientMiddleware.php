<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class ClientMiddleware
{
    public function handle($request, Closure $next){
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->role !== 'client') {
            abort(403);
        }

        return $next($request);
    }

}
