@extends('business.layouts.app')
@section('title', 'Create Product')
@section('content')
    <div class="container mt-4">
        <h4>Add New Product or Service</h4>
        <form action="{{ route('business.products.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="product_id">Select Product</label>
                <select name="product_id" id="product_id" class="form-control" required>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} - {{ $product->brand }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mt-2">
                <label for="price">Your Price</label>
                <input type="number" name="price" class="form-control" step="0.01" required>
            </div>

            <div class="form-group mt-2">
                <label for="stock">Stock</label>
                <input type="number" name="stock" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success mt-3">Add Product</button>
        </form>

    </div>

    <script>
        const typeSelect = document.getElementById('type-select');
        const stockWrapper = document.getElementById('stock-wrapper');
        const imageWrapper = document.getElementById('image-wrapper');

        function toggleFields() {
            const isProduct = typeSelect.value === 'product';
            stockWrapper.style.display = isProduct ? 'block' : 'none';
            imageWrapper.style.display = isProduct ? 'block' : 'none';
        }

        typeSelect.addEventListener('change', toggleFields);
        toggleFields(); // Initial check
    </script>
@endsection
