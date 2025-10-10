<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusinessUserController extends Controller
{
    public function index()
    {
        $users = User::where('business_id', Auth::user()->business_id)->get();
        return view('business.pages.users.index', compact('users'));
    }

    public function create()
    {
        return view('business.pages.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|unique:users',
            'role' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'business_id' => Auth::user()->business_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('business.users.index')->with('success', 'User created successfully.');
    }
}
