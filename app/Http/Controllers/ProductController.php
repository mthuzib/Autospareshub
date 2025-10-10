<?php

namespace App\Http\Controllers;

use App\Models\BusinessProduct;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $business = Auth::user()->business; // assuming user has one business
        $products = $business->products()->withPivot('price', 'stock', 'active')->get();

        return view('business.pages.products.index', compact('products'));
    }


    public function create()
    {
        $categories = Category::get();
        $products = Product::get();
        return view('business.pages.products.create', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $vendorId = Auth::user()->business_id; // assuming vendor logged in

        BusinessProduct::updateOrCreate(
            [
                'business_id' => $vendorId,
                'product_id' => $request->product_id,
            ],
            [
                'price' => $request->price,
                'stock' => $request->stock,
            ]
        );

        return redirect()->back()->with('success', 'Product added to your shop!');
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product); // optional if using policies
        return view('business.pages.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'type' => 'required|in:product,service',
        ]);

        $product->update($request->only('name', 'description', 'price', 'type'));

        return redirect()->route('business.products.index')->with('success', 'Product/Service updated.');
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        $product->delete();

        return redirect()->route('business.products.index')->with('success', 'Deleted successfully.');
    }

    public function shop(Request $request)
{
    $query = Product::with(['vendors' => function($query) {
        $query->wherePivot('active', true)
              ->wherePivot('stock', '>', 0);
    }]);

    // Search
    if ($request->has('search') && $request->search) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $products = $query->paginate(12);

    return view('shop', compact('products'));
}

    public function showProduct(Product $product)
    {
        // Load vendors who sell this product
        $vendors = $product->vendors()
            ->wherePivot('active', true)
            ->wherePivot('stock', '>', 0)
            ->withPivot('price', 'stock')
            ->get();

        return view('product', compact('product', 'vendors'));
    }
}
