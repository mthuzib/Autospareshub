<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\QuotationResponse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BusinessQuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::where('business_id', Auth::user()->business_id)->latest()->get();
        return view('business.pages.quotations.index', compact('quotations'));
    }

    public function create()
    {
        $users = User::where('role', 'customer')->get(); // Adjust as needed
        $business = Auth::user()->business; // assuming user has one business
        $products = $business->products()->withPivot('price', 'stock', 'active')->get();
        return view('business.pages.quotations.create', compact('users', 'products'));
    }

    public function show($id)
    {
        $quotation = Quotation::findOrFail($id);
        return view('business.pages.quotations.show', compact('quotation'));
    }

    public function respondForm($id)
    {
        $quotation = Quotation::findOrFail($id);
        return view('business.pages.quotations.respond', compact('quotation'));
    }

    public function submitResponse(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'message' => 'required|string',
        ]);

        QuotationResponse::create([
            'quotation_id' => $id,
            'business_id' => Auth::user()->id,
            'price' => $request->price,
            'message' => $request->message,
        ]);

        Quotation::where('id', $id)->update(['status' => 'responded']);

        return redirect()->route('business.quotations.index')->with('success', 'Response sent.');
    }

    public function reject($id)
    {
        Quotation::where('id', $id)->update(['status' => 'rejected']);
        return back()->with('success', 'Quotation rejected.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_type' => 'required|in:existing,new',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required',
            'items.*.price' => 'required|min:0',
            'items.*.quantity' => 'required|min:1',
        ]);

        DB::beginTransaction();

        try {
            // 1. Determine customer
            if ($request->customer_type === 'existing') {
                $request->validate([
                    'user_id' => 'required|exists:users,id',
                ]);
                $user = User::find($request->user_id);
            } else {
                $request->validate([
                    'first_name' => 'required|string|max:255',
                    'last_name'  => 'required|string|max:255',
                    'email'      => 'required|email|unique:users,email',
                    'phone'      => 'required|string|max:20',
                ]);

                $user = User::create([
                    'first_name' => $request->first_name,
                    'last_name'  => $request->last_name,
                    'email'      => $request->email,
                    'phone'      => $request->phone,
                    'password'   => Hash::make(Str::random(8)), // generate random password
                    'role'       => 'customer',
                ]);
            }
            // Create the quotation
            $quotation = Quotation::create([
                'user_id' => $user->id,
                'business_id' => Auth::user()->business_id,
                'description' => $request->description ?? NULL,
                'status' => 'assigned',
                'responded_at' => now()
            ]);

            // Create each quotation item
            foreach ($request->items as $item) {
                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'product_id' => $item['product_id'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['quantity'] * $item['price'],
                ]);
            }

            DB::commit();

            return redirect()->route('business.quotations.index')
                ->with('success', 'Quotation created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create quotation: ' . $e->getMessage());
        }
    }
}
