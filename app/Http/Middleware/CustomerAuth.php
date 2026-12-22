<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('user_id')) {
            session(['after_login' => $request->route()?->getName() ?: 'profile']);

            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        return $next($request);
    }
}
