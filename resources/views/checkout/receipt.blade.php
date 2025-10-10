<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Receipt</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Order Receipt</h2>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Order #{{ $order->id }}</h5>
                <p><strong>Customer:</strong> {{ $order->user->first_name }} {{ $order->user->last_name }} ({{ $order->user->email }})</p>
                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                <p><strong>Placed on:</strong> {{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        @php
            // Group items by their vendors
            $itemsByBusiness = [];
            foreach ($order->items as $item) {
                $vendor = $item->product->vendors->first();
                $businessName = $vendor ? $vendor->name : 'Unknown Business';
                $itemsByBusiness[$businessName][] = $item;
            }
        @endphp

        @foreach ($itemsByBusiness as $businessName => $items)
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ $businessName }}</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Unit Price (ZMW)</th>
                                <th>Subtotal (ZMW)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $businessTotal = 0; @endphp
                            @foreach ($items as $item)
                                @php
                                    $subtotal = $item->quantity * $item->unit_price;
                                    $businessTotal += $subtotal;
                                @endphp
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ number_format($subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                            <tr class="table-secondary">
                                <th colspan="3" class="text-end">Vendor Total:</th>
                                <th>ZMW {{ number_format($businessTotal, 2) }}</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        <div class="text-end mb-4">
            <h4>Grand Total: ZMW {{ number_format($order->total_amount, 2) }}</h4>
        </div>

        <div class="mt-4">
            <a href="{{ route('store') }}" class="btn btn-primary">Continue Shopping</a>
            <button onclick="window.print()" class="btn btn-secondary">Print Receipt</button>
        </div>
    </div>
</body>

</html>
