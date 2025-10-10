<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'business'])
            ->orderBy('created_at', 'desc')
            ->paginate(20); // or use ->get() if you don't want pagination

        return view('admin.pages.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'business', 'items.product'])->findOrFail($id);

        return view('admin.pages.orders.show', compact('order'));
    }
}
