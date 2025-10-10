<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\QuotationResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuotationResponseController extends Controller
{
    public function store(Request $request, Quotation $quotation)
    {
        $request->validate([
            'response' => 'nullable|string',
            'price_offer' => 'required|numeric|min:0',
        ]);

        QuotationResponse::create([
            'quotation_id' => $quotation->id,
            'business_id' => Auth::user()->business_id, // assumes business_id on user
            'response' => $request->response,
            'price_offer' => $request->price_offer,
            'status' => 'pending',
        ]);

        $quotation->update([
            'status' => 'responded',
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Quotation response submitted.');
    }
}
