<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index()
    {
        if (!session()->has('cart') || count(session('cart')) == 0) {
            return redirect()->route('shop')->with('error', 'Your cart is empty.');
        }

        return view('user.pages.cart.checkout');
    }


    public function process(Request $request)
    {
        $request->validate([
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'phone'       => 'required|string|max:20',
        ]);

        if (!session()->has('cart') || count(session('cart')) == 0) {
            Log::info('Checkout attempted with empty cart', ['email' => $request->email]);
            return redirect()->route('shop')->with('error', 'Your cart is empty.');
        }

        DB::beginTransaction();

        try {
            Log::info('Starting checkout process', ['email' => $request->email]);

            // Create (or fetch) the customer
            $customer = User::firstOrCreate(
                ['email' => $request->email],
                [
                    'first_name' => $request->first_name,
                    'last_name'  => $request->last_name,
                    'phone'      => $request->phone,
                    'password'   => bcrypt('password123'),
                    'role'       => 'customer'
                ]
            );
            Log::info('Customer created or fetched', ['customer_id' => $customer->id]);

            // Get the business_id from the first item in the cart
            $cartItems = session('cart');
            $businessId = reset($cartItems)['business_id'] ?? null;

            // Create Order
            $order = Order::create([
                'user_id'      => $customer->id,
                'status'       => 'pending',
                'business_id' => $businessId ?? null,
                'total_amount' => collect(session('cart'))->sum(fn($item) => $item['price'] * $item['quantity']),
            ]);
            Log::info('Order created', ['order_id' => $order->id, 'total' => $order->total_amount]);

            // Create Order Items
            foreach (session('cart') as $cartKey => $item) {
            // Extract the actual product_id from the cart key (format: "productId_businessId")
            $productId = explode('_', $cartKey)[0];

            OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => (int)$productId,  // ← FIX: Now it's just the product ID as integer
            'quantity'   => $item['quantity'],
            'unit_price' => $item['price'],
            'sub_total'  => $item['quantity'] * $item['price'],
            ]);
            Log::info('Order item added', ['order_id' => $order->id, 'product_id' => $productId, 'cart_key' => $cartKey, 'quantity' => $item['quantity']]);
            }

            DB::commit();
            Log::info('Checkout process committed', ['order_id' => $order->id]);

            // Clear cart
            session()->forget('cart');

            // Redirect to receipt page
            return redirect()->route('checkout.receipt', $order->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout failed', [
                'email' => $request->email,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function receipt(Order $order)
{
    $order->load([
        'items.product.vendors',
        'user'
    ]);
    return view('checkout.receipt', compact('order'));
}
}
