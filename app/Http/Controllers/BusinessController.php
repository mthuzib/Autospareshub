<?php

namespace App\Http\Controllers;

use App\Mail\BusinessRegistrationMail;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    public function index()
    {
        // Get the authenticated user's business
        $business = auth()->user()->business;

        // If user doesn't have a business, redirect or show error
        if (!$business) {
            return redirect()->route('business.register')
                ->with('error', 'You need to register a business first.');
        }

        // Load relationships to ensure they're available
        $business->load(['products', 'vendorProducts', 'orders']);

        // Vendor dashboard statistics
        $stats = [
            'total_orders' => $business->orders->count(),
            'pending_orders' => $business->orders->where('status', 'pending')->count(),
            'total_revenue' => $business->orders->where('status', 'completed')->sum('total_amount'),
            'total_products' => $business->products->count(),
            'low_stock_products' => $business->vendorProducts->where('stock', '<', 10)->count(),
        ];

        // Recent orders
        $recent_orders = $business->orders()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        // Low stock products
        $low_stock_products = $business->vendorProducts()
            ->with('product')
            ->where('stock', '<', 10)
            ->get();

        return view('agent.dashboard', compact(
            'business',
            'stats',
            'recent_orders',
            'low_stock_products'
        ));
    }

    public function registrationPending()
    {
        // Check if user came from registration
        // if (!session('reference_number')) {
        //     return redirect()->route('home')->with('error', 'Invalid access.');
        // }

        return view('business.registration-pending', [
            // 'referenceNumber' => session('reference_number'),
            'businessName' => session('business_name'),
            'businessEmail' => session('business_email'),
        ]);
    }

    public function show(Business $business)
    {
        return view('admin.pages.businesses.show', compact('business'));
    }

    public function edit(Business $business)
    {
        return view('admin.pages.businesses.edit', compact('business'));
    }

    public function update(Request $request, Business $business)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:businesses,email,' . $business->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $business->update($validated);

        return redirect()->route('admin.businesses.edit', $business->id)
            ->with('success', 'Business updated successfully!');
    }

    public function approve(Business $business)
    {
        try {
            // Generate a random password
            $password = Str::random(10);

            // Optionally, assign this password to the business' associated user account
            $business->owner->update([
                'password' => bcrypt($password),
                'business_id' => $business->id
            ]);

            $email = $business->owner->email;

            // Send email with the generated password
            Mail::to($email)->queue(new BusinessRegistrationMail($business, $password, $email));

            // Update business status
            $business->update(['status' => 'approved']);

            return back()->with('success', 'Business has been approved and login details sent.');
        } catch (\Exception $e) {
            // Log any error in sending
            Log::error('Failed to approve business or send email: ' . $e->getMessage());

            return back()->with('error', 'Something went wrong while approving the business.');
        }
    }

    public function reject(Business $business)
    {
        $business->update(['status' => 'rejected']);
        return back()->with('error', 'Business has been rejected.');
    }
}
