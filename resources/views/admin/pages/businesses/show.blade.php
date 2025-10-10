@extends('admin.layouts.app')

@section('title', 'Show Business')

@section('content')
    <div class="pc-container">
        <div class="pc-content">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Businesses</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0)">{{ $business->id }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mt-4">
                <h2>Business Review</h2>

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @elseif(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                {{-- Business Info --}}
                <div class="card mt-3 shadow-sm">
                    <div class="card-body">
                        <h4>{{ $business->name }}</h4>
                        <p><strong>Business Email:</strong> {{ $business->email }}</p>
                        <p><strong>Business Phone:</strong> {{ $business->phone }}</p>
                        <p><strong>Business Address:</strong> {{ $business->address }}</p>
                        <p><strong>Business Status:</strong>
                            <span
                                class="badge
                        @if ($business->status == 'pending') bg-warning
                        @elseif($business->status == 'approved') bg-success
                        @else bg-danger @endif">
                                {{ ucfirst($business->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                {{-- Business Owner Info --}}
                @if ($business->owner)
                    <div class="card mt-4 shadow-sm">
                        <div class="card-body">
                            <h5>Business Owner Information</h5>
                            <p><strong>First Name:</strong> {{ $business->owner->first_name }}</p>
                            <p><strong>Last Name:</strong> {{ $business->owner->last_name }}</p>
                            <p><strong>Email:</strong> {{ $business->owner->email }}</p>
                            <p><strong>ID Number:</strong> {{ $business->owner->registration_number }}</p>
                            <p><strong>Phone:</strong> {{ $business->owner->phone ?? 'N/A' }}</p>
                        </div>
                    </div>
                @endif

                {{-- Action Buttons --}}
                @if ($business->status == 'pending')
                    <div class="mt-4">
                        <form action="{{ route('admin.businesses.approve', $business->id) }}" method="POST"
                            class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success">Approve</button>
                        </form>

                        <form action="{{ route('admin.businesses.reject', $business->id) }}" method="POST"
                            class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger">Reject</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
