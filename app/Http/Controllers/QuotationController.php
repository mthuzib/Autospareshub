<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuotationController extends Controller
{
    public function create()
    {
        return view('user.pages.quotations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'attachments.*' => 'nullable|file|max:2048',
        ]);

        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $attachments[] = $file->store('quotations', 'public');
            }
        }

        Quotation::create([
            'user_id' => Auth::id(),
            'item_name' => $request->item_name,
            'description' => $request->description,
            'attachments' => $attachments,
            'status' => 'pending',
        ]);

        return redirect()->route('quotations.create')->with('success', 'Quotation request submitted.');
    }

    public function pending()
    {
        $quotations = Quotation::with('user')->where('status', 'pending')->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.pages.quotations.pending', compact('quotations'));
    }

    public function show(Quotation $quotation)
    {
        $quotation->load(['user', 'responses.business']);
        return view('admin.quotations.show', compact('quotation'));
    }
}
