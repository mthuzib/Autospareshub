@extends('business.layouts.app')
@section('title', 'Show Order')
@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Order #{{ $order->id }}</h2>
            <span class="badge fs-6
                @if($order->status == 'pending') bg-warning
                @elseif($order->status == 'processing') bg-primary
                @elseif($order->status == 'completed') bg-success
                @elseif($order->status == 'cancelled') bg-danger
                @else bg-secondary @endif">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Status Update -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                Update Order Status
            </div>
            <div class="card-body">
                <form action="{{ route('business.orders.update-status', $order->id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>🚚 Processing</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅ Completed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                Customer Details
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $order->user->first_name }} {{ $order->user->last_name }}</p>
                <p><strong>Email:</strong> {{ $order->user->email }}</p>
                <p><strong>Phone:</strong> {{ $order->user->phone ?? 'N/A' }}</p>
                <p><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">
                Order Items
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered m-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product/Service</th>
                            <th>Quantity</th>
                            <th>Unit Price (ZMW)</th>
                            <th>Subtotal (ZMW)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->unit_price, 2) }}</td>
                                <td>{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-end mb-4">
            <h4>Total: <strong>ZMW {{ number_format($order->total_amount, 2) }}</strong></h4>
        </div>

        <div class="text-end">
            <a href="{{ route('business.orders.index') }}" class="btn btn-outline-secondary">Back to Orders</a>
        </div>
    </div>
@endsection
