@extends('admin.layouts.app')

@section('title', 'All Orders')

@section('content')
    <div class="pc-container">
        <div class="pc-content">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Orders</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mt-4">
                <h2>Order #{{ $order->order_number }}</h2>

                <div class="mb-3">
                    <strong>Customer:</strong> {{ $order->user->name ?? 'N/A' }}<br>
                    <strong>Business:</strong> {{ $order->business->name ?? 'N/A' }}<br>
                    <strong>Status:</strong>
                    <span
                        class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning text-dark' : 'danger') }}">
                        {{ ucfirst($order->status) }}
                    </span><br>
                    <strong>Ordered At:</strong> {{ $order->created_at->format('d M Y H:i') }}
                </div>

                <h5>Items</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->product->name ?? 'Unknown' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>ZMW {{ number_format($item->unit_price, 2) }}</td>
                                    <td>ZMW {{ number_format($item->unit_price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <h5 class="mt-3">Total: ZMW {{ number_format($order->total_amount, 2) }}</h5>

                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mt-3">Back to Orders</a>
            </div>
        </div>
    </div>
@endsection
