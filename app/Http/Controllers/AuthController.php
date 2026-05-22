<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class AuthController extends Controller
{
    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        try {
            if (Auth::attempt($credentials, $request->filled('remember'))) {
                $request->session()->regenerate();
                return redirect()->intended('/dashboard');
            }

            return back()->withErrors([
                'email' => 'Invalid credentials provided.',
            ]);
        } catch (QueryException $e) {
            Log::error('Database error during login: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'Unable to contact the database. Please try again later.',
            ]);
        } catch (\Throwable $e) {
            Log::error('Unexpected error during login: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'An unexpected error occurred. Please try again later.',
            ]);
        }
    }

    // Show register form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:users',
            'gender'    => 'required|in:male,female',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|confirmed|min:8',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        try {
            $user = User::create($validated);
            Auth::login($user);
            return redirect('/dashboard');
        } catch (QueryException $e) {
            Log::error('Database error during registration: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'Unable to save user to the database. Please try again later.',
            ])->withInput($request->except('password', 'password_confirmation'));
        } catch (\Throwable $e) {
            Log::error('Unexpected error during registration: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'An unexpected error occurred. Please try again later.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
