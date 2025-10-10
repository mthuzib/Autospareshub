<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminProductController extends Controller
{
    public function create()
    {
        // Get approved businesses to attach product to
        $categories = Category::get();

        return view('admin.pages.products.create', compact('categories'));
    }

    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);

        return view('admin.pages.products.index', compact('products'));
    }


    public function store(Request $request)
    {
        Log::info('Admin attempting to create a new product', ['request_data' => $request->all()]);

        try {
            $validated = $request->validate([
                'name'        => 'required|string|max:255',
                'description' => 'nullable|string',
                'type'        => 'required|string',
                'brand'       => 'nullable|string|max:30',
                'model'       => 'nullable|string|max:30',
                'year_range'  => 'nullable|string|max:30',
                'category_id' => 'required|exists:categories,id',
            ]);

            $product = Product::create([
                'name'        => $validated['name'],
                'description' => $validated['description'] ?? null,
                'type'        => $validated['type'],
                'brand'       => $validated['brand'] ?? null,
                'model'       => $validated['model'] ?? null,
                'year_range'  => $validated['year_range'] ?? null,
                'category_id' => $validated['category_id'],
            ]);

            Log::info('Product created successfully', [
                'product_id'   => $product->id,
                'product_name' => $product->name,
            ]);

            return redirect()->back()->with('success', 'Product created successfully!');
        } catch (\Exception $e) {
            Log::error('Failed to create product', [
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return redirect()->back()->with('error', 'Something went wrong while creating the product.');
        }
    }
}
