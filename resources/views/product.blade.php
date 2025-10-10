<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }} - Product Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="header">
        <div class="container">
            <h2>
                <a href="{{ route('home') }}" class="text-white text-decoration-none">
                    🔧 AutoSparesHub Catalog
                </a>
            </h2>
            <a href="{{ route('cart.index') }}" class="cart-badge">
                🛒
                @if (session('cart') && count(session('cart')) > 0)
                    <span class="cart-count">{{ count(session('cart')) }}</span>
                @endif
            </a>
        </div>
    </div>
    <div class="container mt-5">

        {{-- Product Information --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2>{{ $product->name }}</h2>
                <p><strong>Type:</strong> {{ ucfirst($product->type) }}</p>
                <p><strong>Brand:</strong> {{ $product->brand ?? 'N/A' }}</p>
                <p><strong>Model:</strong> {{ $product->model ?? 'N/A' }}</p>
                <p><strong>Year Range:</strong> {{ $product->year_range ?? 'N/A' }}</p>
                <p><strong>Category:</strong> {{ $product->category->name ?? 'Uncategorized' }}</p>
                <p><strong>Description:</strong> {{ $product->description ?? 'No description provided.' }}</p>
            </div>
        </div>

        {{-- Vendors Offering This Product --}}
        <h3>Available from Vendors</h3>
        <div class="table-responsive">
            <table class="table table-bordered mt-3">
                <thead class="table-light">
                    <tr>
                        <th>Vendor</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Price (ZMW)</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vendors as $vendor)
                        <tr>
                            <td>{{ $vendor->name }}</td>
                            <td>{{ $vendor->email }}</td>
                            <td>{{ $vendor->phone }}</td>
                            <td>{{ number_format($vendor->pivot->price, 2) }}</td>
                            <td>{{ $vendor->pivot->stock }}</td>
                            <td>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="business_id" value="{{ $vendor->id }}">
                                    <button type="submit" class="btn btn-sm btn-success">Add to Cart</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No vendors currently stock this product.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Back Button --}}
        <div class="mt-3">
            <a href="{{ route('store') }}" class="btn btn-secondary">← Back to Shop</a>
        </div>

    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
