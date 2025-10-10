<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
{
    $cart = session()->get('cart', []);
    $total = 0;

    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    return view('user.pages.cart.index', compact('cart', 'total'));
}
    public function add(Request $request, $id)
{
    $request->validate([
        'business_id' => 'required|exists:businesses,id',
        'quantity' => 'nullable|integer|min:1'
    ]);

    $product = Product::findOrFail($id);
    $businessId = $request->input('business_id');
    $quantity = $request->input('quantity', 1);

    // Find the vendor for this product
    $vendor = $product->vendors()
        ->where('business_id', $businessId)
        ->wherePivot('active', true)
        ->first();

    if (!$vendor) {
        return back()->with('error', 'Vendor not found or product not available from this vendor.');
    }

    // Check stock availability
    if ($vendor->pivot->stock < $quantity) {
        return back()->with('error', 'Insufficient stock. Only ' . $vendor->pivot->stock . ' items available.');
    }

    $cart = session()->get('cart', []);
    $key = $id . '_' . $businessId; // unique key for product + vendor combo

    if (isset($cart[$key])) {
        $newQuantity = $cart[$key]['quantity'] + $quantity;

        // Check stock again for updated quantity
        if ($vendor->pivot->stock < $newQuantity) {
            return back()->with('error', 'Cannot add more items. Only ' . $vendor->pivot->stock . ' items available.');
        }

        $cart[$key]['quantity'] = $newQuantity;
    } else {
        $cart[$key] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => $vendor->pivot->price,
            'quantity' => $quantity,
            'business_name' => $vendor->name,
            'business_id' => $vendor->id,
            'image' => $product->image,
            'stock' => $vendor->pivot->stock
        ];
    }

    session()->put('cart', $cart);
    return back()->with('success', 'Product added to cart!');
}


    public function update(Request $request, $key)
{
    $request->validate([
        'quantity' => 'required|integer|min:1'
    ]);

    $cart = session()->get('cart');

    if (isset($cart[$key])) {
        // Extract product_id and business_id from the key
        [$productId, $businessId] = explode('_', $key);

        // Check stock availability
        $product = Product::find($productId);
        $vendor = $product->vendors()
            ->where('business_id', $businessId)
            ->first();

        if ($vendor && $vendor->pivot->stock >= $request->quantity) {
            $cart[$key]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
            return back()->with('success', 'Cart updated successfully!');
        } else {
            return back()->with('error', 'Insufficient stock. Only ' . ($vendor->pivot->stock ?? 0) . ' items available.');
        }
    }

    return back()->with('error', 'Item not found in cart.');
}
    public function remove($id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return back()->with('success', 'Item removed successfully!');
    }
    public function clear()
{
    session()->forget('cart');
    return back()->with('success', 'Cart cleared successfully!');
}
}
