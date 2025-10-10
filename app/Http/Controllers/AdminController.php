<?php

namespace App\Http\Controllers;

use App\Mail\BusinessRegistrationMail;
use App\Models\Business;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function index()
{
    $stats = [
        'total_users' => \App\Models\User::count(),
        'total_businesses' => \App\Models\Business::count(),
        'total_orders' => \App\Models\Order::count(),
        'pending_businesses' => \App\Models\Business::where('status', 'pending')->count(),
    ];

    return view('admin.dashboard', compact('stats'));
}

    public function businesses()
    {
        $businesses = Business::orderBy('created_at', 'desc')->paginate(20); // or ->get() if not paginated
        return view('admin.pages.businesses.index', compact('businesses'));
    }
    public function create()
    {
        return view('admin.pages.businesses.create');
    }

    public function storeBusiness(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:businesses,email',
            'phone' => 'required|string|max:20|unique:businesses,phone',
            'address' => 'nullable|string|max:500',
            'status' => 'required|in:approved,pending,inactive',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'owner_email' => 'required|email|unique:users,email',
            'owner_phone' => 'required|string|max:20|unique:users,phone',
        ]);

        $password = substr(md5(time()), 0, 8);
        $hashedPassword = Hash::make($password);
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->owner_email,
            'phone' => $request->owner_phone,
            'password' => $hashedPassword,
            'role' => 'vendor', // if using a `role` column
        ]);

        $business = Business::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => 'approved',
            'owner_id' => $user->id
        ]);

        $business->update([
            'owner_id' => $user->id
        ]);

        $user->update([
            'business_id' => $business->id
        ]);

        Mail::to($user->email)->queue(new BusinessRegistrationMail($business, $password, $user->email));

        return redirect()->route('admin.businesses.index')->with('success', 'Business onboarded successfully.');
    }

    public function users()
    {
        $users = User::where('role', '!=', 'admin')
            ->orderBy('created_at', 'desc')
            ->paginate(20); // or ->get()

        return view('admin.pages.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.pages.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'first_name'  => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        Log::info('Admin updated user details', [
            'admin_id' => Auth::user()->id,
            'user_id' => $user->id,
            'changes' => $validated
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20|unique:users,phone',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'role' => 'admin', // if using a `role` column
        ]);

        return redirect()->route('admin.index')->with('success', 'Admin user created successfully.');
    }
    public function createAdmin()
    {
        return view('admin.pages.admins.create');
    }

    public function admins()
    {
        $users = User::where('role', '=', 'admin')
            ->orderBy('created_at', 'desc')
            ->paginate(20); // or ->get()

        return view('admin.pages.admins.index', compact('users'));
    }
}
