@extends('business.layouts.app')
@section('title', 'Respond to Quotation')
@section('content')
    <div class="container mt-4">
        <h3>Respond to Quotation</h3>
        <form action="{{ route('business.quotations.respond.submit', $quotation->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="price" class="form-label">Proposed Price</label>
                <input type="number" name="price" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Response</button>
        </form>
    </div>
@endsection
