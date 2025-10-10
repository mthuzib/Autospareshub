@extends('business.layouts.app')
@section('title', 'Orders')
@section('content')
    <div class="container mt-4">
        <h3>Orders Management</h3>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($orders->isEmpty())
            <div class="alert alert-info text-center">
                No orders available.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                                <td>K{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge
                                        @if($order->status == 'pending') bg-warning
                                        @elseif($order->status == 'processing') bg-primary
                                        @elseif($order->status == 'completed') bg-success
                                        @elseif($order->status == 'cancelled') bg-danger
                                        @else bg-secondary @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                            Change Status
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <form action="{{ route('business.orders.update-status', $order->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" name="status" value="pending"
                                                            class="dropdown-item {{ $order->status == 'pending' ? 'active' : '' }}">
                                                        ⏳ Pending
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('business.orders.update-status', $order->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" name="status" value="processing"
                                                            class="dropdown-item {{ $order->status == 'processing' ? 'active' : '' }}">
                                                        🚚 Processing
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('business.orders.update-status', $order->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" name="status" value="completed"
                                                            class="dropdown-item {{ $order->status == 'completed' ? 'active' : '' }}">
                                                        ✅ Completed
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('business.orders.update-status', $order->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" name="status" value="cancelled"
                                                            class="dropdown-item {{ $order->status == 'cancelled' ? 'active' : '' }}">
                                                        ❌ Cancelled
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                    <a href="{{ route('business.orders.show', $order->id) }}"
                                       class="btn btn-sm btn-info mt-1">View Details</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
