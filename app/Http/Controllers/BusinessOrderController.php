<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class BusinessOrderController extends Controller
{
    public function index()
    {
        $vendorId = Auth::user()->business_id;
        $orders = Order::where('business_id', $vendorId)->latest()->get();

        return view('business.pages.orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = User::where('role', 'customer')->get();
        $business = Auth::user()->business; // assuming user has one business
        $products = $business->products()->withPivot('price', 'stock', 'active')->get();
        return view('business.pages.orders.create', compact('customers', 'products'));
    }

    public function show(Order $order)
    {
        if ($order->business_id !== Auth::user()->business_id) {
            abort(Response::HTTP_FORBIDDEN, 'Unauthorized action.');
        }

        return view('business.pages.orders.show', compact('order'));
    }

    public function store(Request $request)
    {
        dd($request);
        $request->validate([
            'customer_id' => 'required|exists:users,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;

            // Create the order
            $order = Order::create([
                'user_id' => $request->customer_id,
                'business_id' => Auth::user()->business_id,
                'total_amount' => 0,
                'status' => 'completed'
            ]);

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $quantity = (int) $item['quantity'];
                $unitPrice = $product->price;
                $subtotal = $quantity * $unitPrice;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                $totalAmount += $subtotal;
            }

            $order->update(['total_amount' => $totalAmount]);

            DB::commit();

            return redirect()->back()->with('success', 'Order created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to create order: ' . $e->getMessage());
        }
    }
    public function updateStatus(Request $request, Order $order)
{
    // Check if the order belongs to the vendor's business
    if ($order->business_id !== Auth::user()->business_id) {
        abort(403, 'Unauthorized action.');
    }

    $request->validate([
        'status' => 'required|in:pending,processing,completed,cancelled'
    ]);

    $previousStatus = $order->status;
    $newStatus = $request->status;

    DB::beginTransaction();

    try {
        // Update order status
        $order->update(['status' => $newStatus]);

        // Handle stock updates when order is completed
        if ($newStatus === 'completed' && $previousStatus !== 'completed') {
            foreach ($order->items as $item) {
                // Find the vendor's product stock record
                $businessProduct = \App\Models\BusinessProduct::where('business_id', $order->business_id)
                    ->where('product_id', $item->product_id)
                    ->first();

                if ($businessProduct) {
                    // Calculate new stock (current stock minus ordered quantity)
                    $newStock = $businessProduct->stock - $item->quantity;

                    // Ensure stock doesn't go negative
                    if ($newStock >= 0) {
                        $businessProduct->update(['stock' => $newStock]);

                        Log::info('Stock updated for completed order', [
                            'order_id' => $order->id,
                            'product_id' => $item->product_id,
                            'business_id' => $order->business_id,
                            'quantity_sold' => $item->quantity,
                            'previous_stock' => $businessProduct->stock + $item->quantity,
                            'new_stock' => $newStock
                        ]);
                    } else {
                        // If stock would go negative, log warning but continue
                        Log::warning('Insufficient stock for order completion', [
                            'order_id' => $order->id,
                            'product_id' => $item->product_id,
                            'available_stock' => $businessProduct->stock,
                            'requested_quantity' => $item->quantity
                        ]);
                    }
                }
            }
        }

        // Handle stock restoration if order is cancelled from completed status
        if ($newStatus === 'cancelled' && $previousStatus === 'completed') {
            foreach ($order->items as $item) {
                $businessProduct = \App\Models\BusinessProduct::where('business_id', $order->business_id)
                    ->where('product_id', $item->product_id)
                    ->first();

                if ($businessProduct) {
                    $businessProduct->increment('stock', $item->quantity);

                    Log::info('Stock restored for cancelled order', [
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity_restored' => $item->quantity
                    ]);
                }
            }
        }

        DB::commit();

        return back()->with('success', 'Order status updated to ' . $newStatus . ' and stock adjusted!');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Order status update failed', [
            'order_id' => $order->id,
            'error' => $e->getMessage()
        ]);
        return back()->with('error', 'Failed to update order status: ' . $e->getMessage());
    }
}
}
