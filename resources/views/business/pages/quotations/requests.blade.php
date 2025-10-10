@extends('business.layouts.app')
@section('title', 'View Quotation')
@section('content')
    <div class="container mt-4">
        <h3>Quotation Details</h3>
        <p><strong>Customer:</strong> {{ $quotation->user->first_name . ' ' . $quotation->user->last_name }}</p>
        <p><strong>Service:</strong> {{ $quotation->title }}</p>
        <p><strong>Message:</strong> {{ $quotation->description }}</p>
        <p><strong>Status:</strong> <span class="badge bg-info">{{ ucfirst($quotation->status) }}</span></p>

        @if ($quotation->status === 'pending')
            <a href="{{ route('business.quotations.respond', $quotation->id) }}" class="btn btn-success">Respond</a>
            <form action="{{ route('business.quotations.reject', $quotation->id) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <button class="btn btn-danger">Reject</button>
            </form>
        @endif
    </div>
@endsection
