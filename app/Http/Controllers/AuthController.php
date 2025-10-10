<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function adminLoginPage()
    {
        return view('admin.pages.login');
    }

    public function businessLoginPage()
    {
        return view('business.pages.login');
    }

    public function userLogin()
    {
        return view('user.pages.login');
    }
    public function adminLogin(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role !== 'admin') {
                Auth::logout();
                return $request->expectsJson()
                    ? response()->json(['message' => 'Invalid credentials'], 403)
                    : redirect()->back()->with('error', 'Invalid credentials');
            }

            $token = $user->createToken('AdminAuthToken')->plainTextToken;

            return $request->expectsJson()
                ? response()->json([
                    'message' => 'Login successful',
                    'user' => $user,
                    'token' => $token
                ], 200)
                : redirect()->route('admin.dashboard');
        }

        // Authentication failed
        return $request->expectsJson()
            ? response()->json(['message' => 'Invalid credentials'], 401)
            : redirect()->back()->with('error', 'Invalid credentials');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role === 'vendor') {
                return redirect()->route('business.dashboard');
            } elseif ($user->role === 'customer') {
                return redirect()->route('store')->with('success', 'You have successfully logged in!');
            } else {
                Auth::logout();
                return $request->expectsJson()
                    ? response()->json(['message' => 'Invalid credentials'], 403)
                    : redirect()->back()->withErrors(['email' => 'Invalid credentials']);
            }
        }

        return $request->expectsJson()
            ? response()->json(['message' => 'Invalid credentials'], 401)
            : redirect()->back()->withErrors(['email' => 'Invalid credentials']);
    }
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate the CSRF token
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out.');
    }
}
