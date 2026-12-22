<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next, ?string $role = null): Response
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        if ($role !== null && session('admin_role') !== $role) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Only the main administrator can open that page.');
        }

        return $next($request);
    }
}
