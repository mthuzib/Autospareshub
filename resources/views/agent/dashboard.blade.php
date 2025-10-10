@extends('business.layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <!-- Welcome Card -->
            <div class="col-lg-8 mb-4 order-0">
                <div class="card">
                    <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">Congratulations {{ auth()->user()->first_name }}! 🎉</h5>
                                <p class="mb-4">
                                    @if($stats['total_orders'] > 0)
                                        You have <span class="fw-bold">{{ $stats['total_orders'] }}</span> total orders.
                                        @if($stats['pending_orders'] > 0)
                                            <span class="text-warning">{{ $stats['pending_orders'] }} need attention.</span>
                                        @endif
                                    @else
                                        Welcome to your business dashboard! Start adding products to get orders.
                                    @endif
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('business.products.create') }}" class="btn btn-sm btn-primary">Add Product</a>
                                    <a href="{{ route('business.products.index') }}" class="btn btn-sm btn-outline-primary">View Products</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">
                            <div class="card-body pb-0 px-0 px-md-4">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="col-lg-4 col-md-4 order-1">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="{{ asset('src/agent/assets/img/icons/unicons/chart-success.png') }}" alt="chart success"
                                            class="rounded" />
                                    </div>
                                </div>
                                <span class="fw-semibold d-block mb-1">Revenue</span>
                                <h3 class="card-title mb-2">K{{ number_format($stats['total_revenue'], 2) }}</h3>
                                <small class="text-success fw-semibold">
                                    <i class="bx bx-up-arrow-alt"></i> Total Earnings
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="{{ asset('src/agent/assets/img/icons/unicons/wallet-info.png') }}" alt="Credit Card"
                                            class="rounded" />
                                    </div>
                                </div>
                                <span>Total Orders</span>
                                <h3 class="card-title text-nowrap mb-1">{{ $stats['total_orders'] }}</h3>
                                <small class="text-warning fw-semibold">
                                    @if($stats['pending_orders'] > 0)
                                        {{ $stats['pending_orders'] }} pending
                                    @else
                                        All processed
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products & Low Stock -->
            <div class="col-12 col-lg-8 order-2 order-md-3 order-lg-2 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Products Overview</h5>
                        <a href="{{ route('business.products.index') }}" class="btn btn-sm btn-primary">Manage Products</a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar flex-shrink-0 me-3">
                                        <span class="avatar-initial rounded bg-label-primary">
                                            <i class="bx bx-package"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <span class="d-block fw-semibold">Total Products</span>
                                        <h4 class="mb-0">{{ $stats['total_products'] }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar flex-shrink-0 me-3">
                                        <span class="avatar-initial rounded bg-label-warning">
                                            <i class="bx bx-error"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <span class="d-block fw-semibold">Low Stock</span>
                                        <h4 class="mb-0">{{ $stats['low_stock_products'] }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($low_stock_products->count() > 0)
                        <div class="mt-4">
                            <h6 class="mb-2">Low Stock Alert</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Stock</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($low_stock_products as $business_product)
                                        <tr>
                                            <td>{{ $business_product->product->name }}</td>
                                            <td>
                                                <span class="badge bg-label-warning">{{ $business_product->stock }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('business.products.show', $business_product->product_id) }}"
                                                   class="btn btn-sm btn-outline-primary">Restock</a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recent Orders & Quick Stats -->
            <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
                <div class="row">
                    <div class="col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="{{ asset('src/agent/assets/img/icons/unicons/paypal.png') }}" alt="Credit Card"
                                            class="rounded" />
                                    </div>
                                </div>
                                <span class="d-block mb-1">Pending Orders</span>
                                <h3 class="card-title text-nowrap mb-2">{{ $stats['pending_orders'] }}</h3>
                                <small class="text-warning fw-semibold">
                                    Need attention
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="{{ asset('src/agent/assets/img/icons/unicons/cc-primary.png') }}" alt="Credit Card"
                                            class="rounded" />
                                    </div>
                                </div>
                                <span class="fw-semibold d-block mb-1">Completed</span>
                                <h3 class="card-title mb-2">{{ $stats['total_orders'] - $stats['pending_orders'] }}</h3>
                                <small class="text-success fw-semibold">Orders delivered</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0 me-2">Recent Orders</h5>
                        <a href="{{ route('business.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="card-body">
                        @if($recent_orders->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recent_orders as $order)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Order #{{ $order->id }}</h6>
                                        <small class="text-muted">K{{ number_format($order->total_amount, 2) }}</small>
                                    </div>
                                    <span class="badge
                                        @if($order->status == 'completed') bg-label-success
                                        @elseif($order->status == 'pending') bg-label-warning
                                        @elseif($order->status == 'processing') bg-label-primary
                                        @else bg-label-danger @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                                <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-4">
                            <i class="bx bx-package display-4 text-muted"></i>
                            <p class="mt-2 text-muted">No orders yet</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 col-6 mb-3">
                                <a href="{{ route('business.products.create') }}" class="btn btn-outline-primary w-100">
                                    <i class="bx bx-plus me-2"></i>
                                    Add Product
                                </a>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <a href="{{ route('business.products.index') }}" class="btn btn-outline-success w-100">
                                    <i class="bx bx-list-ul me-2"></i>
                                    Manage Products
                                </a>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <a href="{{ route('business.orders.index') }}" class="btn btn-outline-info w-100">
                                    <i class="bx bx-cart me-2"></i>
                                    View Orders
                                </a>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <a href="{{ route('business.quotations.index') }}" class="btn btn-outline-warning w-100">
                                    <i class="bx bx-message me-2"></i>
                                    Quotations
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
