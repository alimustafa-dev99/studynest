<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'student',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    

public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    // Create a unique key using email and IP address.
    $key = \Illuminate\Support\Str::lower($credentials['email'])
        . '|' . $request->ip();

    // Block login attempts after five failures.
    if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, 5)) {
        $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($key);

        return back()
            ->withErrors([
                'email' => "Too many failed login attempts. Try again in {$seconds} seconds.",
            ])
            ->onlyInput('email');
    }

    // Check the submitted credentials.
    if (Auth::attempt($credentials)) {
        // Reset failed attempts after successful login.
        \Illuminate\Support\Facades\RateLimiter::clear($key);

        // Regenerate the session ID.
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // Record the failed attempt for a 15-minute decay window.
    \Illuminate\Support\Facades\RateLimiter::hit($key, 900);

    // Show the same message for an incorrect email or password.
    return back()
        ->withErrors([
            'email' => 'Invalid email or password',
        ])
        ->onlyInput('email');
}



    public function logout(Request $request)
    {
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('home');
    }

    
    public function dashboard()
    {
        $user = auth()->user();

        return match ($user->role) {
            'student' => redirect()->route('student.dashboard'),
            'instructor' => redirect()->route('instructor.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => abort(403),
        };
    }

}
