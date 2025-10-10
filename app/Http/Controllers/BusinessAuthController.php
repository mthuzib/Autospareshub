<?php

namespace App\Http\Controllers;

use App\Mail\BusinessRegistrationMail;
use App\Models\Business;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BusinessAuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('business.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            // Business details
            'business_name'   => 'required|string|max:255',
            'business_email'  => 'required|email|unique:businesses,email',
            'business_phone'  => 'required|string|max:20',
            'address'         => 'required|string|max:255',
            'description'     => 'nullable|string',

            // Owner details
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'required|string|max:255',
            'owner_email'     => 'required|email|unique:users,email',
            'owner_id'        => 'required|unique:users,registration_number',
            'owner_phone'     => 'required|string|max:20',
        ]);

        DB::beginTransaction();

        try {
            Log::info('Business registration started', [
                'business_name' => $request->business_name,
                'owner_email'   => $request->owner_email,
            ]);

            // Generate a random password
            $password = Str::random(10);
            // 1. Create the owner (User)
            $owner = User::create([
                'first_name'          => $request->first_name,
                'last_name'           => $request->last_name,
                'email'               => $request->owner_email,
                'phone'               => $request->owner_phone,
                'registration_number' => $request->owner_id,
                'role'                => 'vendor',
                'password' => bcrypt($password)
            ]);
            Log::info('Owner created successfully', ['owner_id' => $owner->id]);

            // 2. Create the business linked to owner
            $business = Business::create([
                'name'        => $request->business_name,
                'email'       => $request->business_email,
                'phone'       => $request->business_phone,
                'address'     => $request->address,
                'description' => $request->description,
                'status'      => 'pending',  // default until admin approves
                'owner_id'    => $owner->id,
            ]);

            $owner->business_id = $business->id;
            Log::info('Business created successfully', ['business_id' => $business->id]);

            // Store data in session for the pending page
            session([
                'business_name'  => $business->name,
                'business_email' => $business->email,
            ]);
            Log::info('Business session data stored', ['session' => session()->all()]);

            DB::commit();
            Log::info('Business registration committed successfully');

            return redirect()->route('business.registration.pending');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Business registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
