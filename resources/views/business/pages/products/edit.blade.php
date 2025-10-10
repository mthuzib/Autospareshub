@extends('business.layouts.app')
@section('title', 'Edit Product')
@section('content')
    <div class="container mt-4">
        <h4>Edit Product or Service</h4>
        <form action="{{ route('business.products.update', $product) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Type</label>
                <select name="type" class="form-control" required>
                    <option value="product" {{ $product->type == 'product' ? 'selected' : '' }}>Product</option>
                    <option value="service" {{ $product->type == 'service' ? 'selected' : '' }}>Service</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Price (ZMW)</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" rows="3" class="form-control">{{ $product->description }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
