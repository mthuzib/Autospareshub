@extends('admin.layouts.app')

@section('title', 'Onboard Business')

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
                                <li class="breadcrumb-item"><a href="javascript: void(0)">Onboard Business</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mt-4">
                <h2 class="mb-4">Onboard New Business</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>There were some problems with your input:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.businesses.store') }}" method="POST">
                    @csrf

                    {{-- Business Details --}}
                    <h5 class="mb-3">Business Details</h5>
                    <div class="mb-3">
                        <label for="name" class="form-label">Business Name</label>
                        <input type="text" name="name" id="name" class="form-control" required
                            value="{{ old('name') }}">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Business Email</label>
                        <input type="email" name="email" id="email" class="form-control" required
                            value="{{ old('email') }}">
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Business Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control" required
                            value="{{ old('phone') }}">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Business Address</label>
                        <textarea name="address" id="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        </select>
                    </div>

                    {{-- Business Owner Details --}}
                    <hr class="my-4">
                    <h5 class="mb-3">Business Owner Details</h5>

                    <div class="mb-3">
                        <label for="first_name" class="form-label">Owner First Name</label>
                        <input type="text" name="first_name" id="first_name" class="form-control"
                            value="{{ old('first_name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="last_name" class="form-label">Owner Last Name</label>
                        <input type="text" name="last_name" id="last_name" class="form-control"
                            value="{{ old('last_name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="owner_email" class="form-label">Owner Email</label>
                        <input type="email" name="owner_email" id="owner_email" class="form-control"
                            value="{{ old('owner_email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="owner_phone" class="form-label">Owner Phone</label>
                        <input type="text" name="owner_phone" id="owner_phone" class="form-control"
                            value="{{ old('owner_phone') }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Onboard Business</button>
                    <a href="{{ route('admin.businesses.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
