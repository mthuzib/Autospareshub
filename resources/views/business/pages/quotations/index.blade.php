@extends('business.layouts.app')
@section('title', 'Quotations')
@section('content')
    <div class="container mt-4">
        <h3>Quotations</h3>

        @if ($quotations->isEmpty())
            <div class="alert alert-info text-center">
                No quotations available.
            </div>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Product/Service</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($quotations as $quotation)
                        <tr>
                            <td>{{ $quotation->user->first_name . ' ' . $quotation->user->last_name }}</td>
                            <td>{{ $quotation->items->count() }}</td>
                            <td>
                                <span
                                    class="badge bg-{{ $quotation->status == 'pending' ? 'warning' : ($quotation->status == 'responded' ? 'success' : 'danger') }}">
                                    {{ ucfirst($quotation->status) }}
                                </span>
                            </td>
                            <td>{{ $quotation->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('business.quotations.show', $quotation->id) }}"
                                    class="btn btn-sm btn-primary">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
