<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Your Shopping Cart</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if(isset($cart) && count($cart) > 0)
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Product</th>
                        <th>Vendor</th>
                        <th>Price (ZMW)</th>
                        <th>Quantity</th>
                        <th>Subtotal (ZMW)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach ($cart as $key => $item)
                        @php
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $item['name'] }}</strong>
                                @if(isset($item['image']))
                                    <br><img src="{{ asset('storage/' . $item['image']) }}" width="50" alt="{{ $item['name'] }}">
                                @endif
                            </td>
                            <td>{{ $item['business_name'] }}</td>
                            <td>{{ number_format($item['price'], 2) }}</td>
                            <td>
                                <form action="{{ route('cart.update', $key) }}" method="POST" class="d-flex">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                           max="{{ $item['stock'] ?? 99 }}" class="form-control w-50">
                                    <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
                                </form>
                                @if(isset($item['stock']))
                                    <small class="text-muted">Stock: {{ $item['stock'] }}</small>
                                @endif
                            </td>
                            <td>{{ number_format($subtotal, 2) }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $key) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    <tr class="table-active">
                        <td colspan="4" class="text-end"><strong>Total:</strong></td>
                        <td colspan="2"><strong>ZMW {{ number_format($total, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>

            <div class="d-flex justify-content-between">
                <a href="{{ route('store') }}" class="btn btn-secondary">Continue Shopping</a>
                <div>
                    <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-warning me-2">Clear Cart</button>
                    </form>
                    <a href="{{ route('checkout') }}" class="btn btn-success">Proceed to Checkout</a>
                </div>
            </div>
        @else
            <div class="alert alert-info text-center">
                <h4>Your cart is empty</h4>
                <p>Browse our products and add some items to your cart!</p>
                <a href="{{ route('store') }}" class="btn btn-primary">Go Shopping</a>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
