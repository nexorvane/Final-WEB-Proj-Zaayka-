<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session()->has('user_id')) {
            return redirect()->route('profile');
        }

        return view('pages.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'email.*' => 'Please enter your email and password.',
            'password.*' => 'Please enter your email and password.',
        ]);

        $user = User::where('email', trim($validated['email']))->first();

        if ($user && password_verify($validated['password'], $user->password_hash)) {
            $request->session()->regenerate();
            session([
                'user_id' => $user->id,
                'user_name' => $user->full_name,
            ]);

            $next = session()->pull('after_login', 'profile');
            $target = in_array($next, ['order', 'cart'], true) ? $next : 'profile';

            return redirect()->route($target)->with('success', 'Welcome back, ' . $user->full_name . '!');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Incorrect email or password.']);
    }

    public function showRegister(): View|RedirectResponse
    {
        if (session()->has('user_id')) {
            return redirect()->route('profile');
        }

        return view('pages.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'password' => ['required', 'string', 'min:8', 'same:confirm'],
            'confirm' => ['required', 'string'],
        ], [
            'name.required' => 'Please enter your full name.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'An account with this email already exists. Please log in.',
            'phone.regex' => 'Please enter a valid phone number.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.same' => 'Passwords do not match.',
        ]);

        $user = User::create([
            'full_name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'password_hash' => password_hash($validated['password'], PASSWORD_DEFAULT),
        ]);

        $request->session()->regenerate();
        session([
            'user_id' => $user->id,
            'user_name' => $user->full_name,
        ]);

        $next = session()->pull('after_login', 'profile');
        $target = in_array($next, ['order', 'cart'], true) ? $next : 'profile';

        return redirect()->route($target)->with('success', 'Welcome to Zaayka, ' . $user->full_name . '!');
    }

    public function logout(Request $request): RedirectResponse
    {
        session()->forget(['user_id', 'user_name']);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }

    public function profile(): View|RedirectResponse
    {
        $user = User::find(session('user_id'));
        if (!$user) {
            session()->forget(['user_id', 'user_name']);

            return redirect()->route('login')->with('error', 'Your account could not be found. Please log in again.');
        }

        $orders = $user->orders()
            ->withSum('items as items_count', 'quantity')
            ->orderByDesc('created_at')
            ->get();

        $spent = $orders->where('status', '!=', 'Cancelled')->sum('total');

        return view('pages.profile', compact('user', 'orders', 'spent'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = User::find(session('user_id'));
        if (!$user) {
            return redirect()->route('login');
        }

        $form = $request->input('form');

        if ($form === 'details') {
            $validated = $request->validate([
                'full_name' => ['required', 'string', 'max:100'],
                'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
                'address' => ['nullable', 'string', 'max:255'],
            ], [
                'full_name.required' => 'Please enter your name.',
                'phone.regex' => 'Please enter a valid phone number.',
            ]);

            $user->update([
                'full_name' => trim($validated['full_name']),
                'phone' => trim($validated['phone']),
                'address' => ($validated['address'] ?? '') !== '' ? trim($validated['address']) : null,
            ]);
            session(['user_name' => $user->full_name]);

            return redirect()->route('profile')->with('success', 'Your details have been updated.');
        }

        if ($form === 'password') {
            $validated = $request->validate([
                'current_password' => ['required', 'string'],
                'new_password' => ['required', 'string', 'min:8', 'same:confirm_password'],
                'confirm_password' => ['required', 'string'],
            ], [
                'new_password.min' => 'New password must be at least 8 characters.',
                'new_password.same' => 'New passwords do not match.',
            ]);

            if (!password_verify($validated['current_password'], $user->password_hash)) {
                return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
            }

            $user->update([
                'password_hash' => password_hash($validated['new_password'], PASSWORD_DEFAULT),
            ]);

            return redirect()->route('profile')->with('success', 'Your password has been changed.');
        }

        return redirect()->route('profile');
    }
}
