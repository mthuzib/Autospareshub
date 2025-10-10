<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Checkout</h2>

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf

            <h5>Customer Information</h5>
            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <h5>Order Summary</h5>
            <ul class="list-group mb-3">
                @php $total = 0; @endphp
                @foreach (session('cart', []) as $item)
                    @php
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    @endphp
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>{{ $item['name'] }}</strong> x {{ $item['quantity'] }}<br>
                                <small class="text-muted">From:
                                    {{ $item['business_name'] ?? 'Unknown Business' }}</small>
                            </div>
                            <div>ZMW {{ number_format($subtotal, 2) }}</div>
                        </div>
                    </li>
                @endforeach
                <li class="list-group-item d-flex justify-content-between">
                    <strong>Total</strong>
                    <strong>ZMW {{ number_format($total, 2) }}</strong>
                </li>
            </ul>

            <h5>Payment Method</h5>
            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod"
                        checked>
                    <label class="form-check-label" for="cod">
                        Cash on Delivery
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="mobile_money"
                        value="mobile_money">
                    <label class="form-check-label" for="mobile_money">
                        Mobile Money
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="card" value="card">
                    <label class="form-check-label" for="card">
                        Debit / Credit Card
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100">Place Order</button>
        </form>
    </div>
</body>

</html>
