<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>AutoSparesHub Catalog</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-red: #0f0470;
            --light-red: #210457;
            --dark-red: #074170;
            --text-dark: #212121;
            --border-light: #e0e0e0;
        }

        body {
            background-color: #fafafa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--dark-red) 100%);
            color: white;
            padding: 1.5rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }

        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.75rem;
            letter-spacing: 1px;
        }

        .cart-badge {
            position: relative;
            font-size: 1.8rem;
            text-decoration: none;
            color: white;
            transition: transform 0.2s;
        }

        .cart-badge:hover {
            transform: scale(1.1);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -12px;
            background: #ffc107;
            color: #000;
            font-size: 0.8rem;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        /* Product Cards */
        .product-card {
            background: white;
            border: 1px solid var(--border-light);
            border-radius: 10px;
            transition: all 0.3s ease;
            height: 100%;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
            border-color: var(--primary-red);
        }

        .card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
        }

        .card-title {
            color: var(--dark-red);
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .card-text {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 1rem;
            line-height: 1.5;
            flex-grow: 1;
        }

        .price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-red);
            margin-bottom: 1rem;
        }

        /* Buttons */
        .btn-order {
            background-color: var(--primary-red);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            transition: all 0.2s ease;
            width: 100%;
        }

        .btn-order:hover {
            background-color: var(--dark-red);
            transform: translateY(-2px);
        }

        .btn-login {
            border: 2px solid var(--primary-red);
            color: var(--primary-red);
            background: transparent;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            transition: all 0.2s ease;
            width: 100%;
            text-decoration: none;
            text-align: center;
        }

        .btn-login:hover {
            background-color: var(--primary-red);
            color: white;
            text-decoration: none;
        }

        /* Form Styles */
        .form-select, .form-control {
            border: 1px solid var(--border-light);
            border-radius: 6px;
        }

        .form-select:focus, .form-control:focus {
            border-color: var(--primary-red);
            box-shadow: 0 0 0 0.2rem rgba(244, 67, 54, 0.25);
        }

        .form-label {
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        /* Pagination */
        .pagination-container {
            margin-top: 2rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            border: 1px solid var(--border-light);
        }

        .pagination .page-link {
            color: var(--primary-red);
            border: 1px solid var(--border-light);
            margin: 0 2px;
            border-radius: 6px;
        }

        .pagination .page-link:hover {
            background-color: var(--light-red);
            border-color: var(--primary-red);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-red);
            border-color: var(--primary-red);
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="container">
            <h2>
                <a href="{{ route('home') }}" class="text-white text-decoration-none">
                    🔧 Auto Spares Shop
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

    <div class="container">
        <!-- Simple Search Bar -->
        <div class="row mb-4">
            <div class="col-md-6 mx-auto">
                <form action="{{ route('store') }}" method="GET" class="d-flex">
                    <input type="text"
                           name="search"
                           class="form-control me-2"
                           placeholder="Search products..."
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
        </div>

        <div class="row">
            @foreach ($products as $product)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card product-card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">{{ $product->description }}</p>

                            @auth
                                <!-- VENDOR SELECTION FORM -->
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                                    @csrf

                                    <!-- VENDOR SELECTION -->
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Select Vendor:</label>
                                        <select name="business_id" class="form-select form-select-sm" required>
                                            <option value="">-- Choose Vendor --</option>
                                            @foreach($product->vendors as $vendor)
                                                @if($vendor->pivot->active && $vendor->pivot->stock > 0)
                                                    <option value="{{ $vendor->id }}">
                                                        {{ $vendor->name }} - ZMW {{ number_format($vendor->pivot->price, 2) }}
                                                        @if($vendor->pivot->stock < 10)
                                                            (Only {{ $vendor->pivot->stock }} left)
                                                        @else
                                                            (In stock)
                                                        @endif
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- QUANTITY -->
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Quantity:</label>
                                        <input type="number" name="quantity" value="1" min="1" class="form-control form-control-sm">
                                    </div>

                                    <!-- ADD TO CART BUTTON -->
                                    <button type="submit" class="btn-order w-100">
                                        Add to Cart
                                    </button>
                                </form>
                            @else
                                <div class="price small text-muted mb-2">
                                    @if($product->vendors->count() > 0)
                                        From ZMW {{ number_format($product->vendors->min('pivot.price'), 2) }}
                                    @else
                                        Price not available
                                    @endif
                                </div>
                                <a href="{{ route('show.product', $product) }}" class="btn-login mt-auto w-100">
                                    View Product
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center">
            <div class="pagination-container">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
