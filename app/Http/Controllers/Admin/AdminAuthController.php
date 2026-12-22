<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $lockedUntil = (int) session('admin_lock', 0);
        if (time() < $lockedUntil) {
            return back()->withErrors(['username' => 'Too many failed attempts. Please wait a few minutes and try again.']);
        }

        $username = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');

        $admin = Admin::where('username', $username)->first();

        if ($admin && password_verify($password, $admin->password_hash)) {
            $request->session()->regenerate();
            session([
                'admin_id' => $admin->id,
                'admin_name' => $admin->full_name,
                'admin_role' => $admin->role,
            ]);
            session()->forget(['admin_fails', 'admin_lock']);

            try {
                $admin->update(['last_login' => now()]);
            } catch (\Throwable $e) {
                // ignore if column unavailable
            }

            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $admin->full_name . '!');
        }

        $fails = ((int) session('admin_fails', 0)) + 1;
        if ($fails >= 5) {
            session(['admin_lock' => time() + 300, 'admin_fails' => 0]);
        } else {
            session(['admin_fails' => $fails]);
        }

        return back()->withInput($request->only('username'))
            ->withErrors(['username' => 'Incorrect username or password.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        session()->forget(['admin_id', 'admin_name', 'admin_role']);
        $request->session()->regenerate();

        return redirect()->route('admin.login')->with('success', 'You have been logged out.');
    }
}
