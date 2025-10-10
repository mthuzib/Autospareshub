@extends('business.layouts.app')
@section('title', 'Products')
@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Your Products & Services</h4>
            <a href="{{ route('business.products.create') }}" class="btn btn-primary">Add New</a>
        </div>

        @if ($products->isEmpty())
            <p>No items added yet.</p>
        @else
            <h2>My Products</h2>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @elseif(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <table class="table table-bordered mt-4">
                <thead class="table-light">
                    <tr>
                        <th>Product Name</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Price (ZMW)</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ ucfirst($product->type) }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>{{ number_format($product->pivot->price, 2) }}</td>
                            <td>{{ $product->pivot->stock }}</td>
                            <td>
                                @if ($product->pivot->active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="" class="btn btn-sm btn-primary">Edit</a>
                                <form action="" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>
@endsection
