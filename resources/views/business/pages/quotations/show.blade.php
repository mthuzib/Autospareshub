@extends('business.layouts.app')
@section('title', 'View Quotation')
@section('content')
    <div class="container mt-4">
        <h3>Quotation Details</h3>

        <div class="card mb-4">
            <div class="card-body">
                <p><strong>Customer:</strong> {{ $quotation->user->first_name . ' ' . $quotation->user->last_name }}
                    ({{ $quotation->user->email }})</p>
                <p><strong>Description:</strong> {{ $quotation->description ?? '-' }}</p>
                <p><strong>Date Created:</strong> {{ $quotation->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>

        <h5>Quoted Items</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item Title</th>
                    <th>Price (ZMW)</th>
                    <th>Quantity (ZMW)</th>
                    <th>Subtotal (ZMW)</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach ($quotation->items as $index => $item)
                    @php $total += $item->subtotal; @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
                <tr class="table-secondary">
                    <td colspan="4" class="text-end"><strong>Total</strong></td>
                    <td><strong>{{ number_format($total, 2) }} ZMW</strong></td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('business.quotations.index') }}" class="btn btn-secondary">Back to Quotations</a>
    </div>
@endsection
