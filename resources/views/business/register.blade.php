<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register Your Business</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Register Your Business</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('business.register.store') }}" method="POST">
            @csrf

            {{-- Business Details --}}
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    Business Details
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Business Name</label>
                        <input type="text" name="business_name" class="form-control" required
                            value="{{ old('business_name') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Business Email</label>
                        <input type="email" name="business_email" class="form-control" required
                            value="{{ old('business_email') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="business_phone" class="form-control" required
                            value="{{ old('business_phone') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" required value="{{ old('address') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Business Owner Details --}}
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    Business Owner Details
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" required
                            value="{{ old('first_name') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" required
                            value="{{ old('last_name') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Owner Email</label>
                        <input type="email" name="owner_email" class="form-control" required
                            value="{{ old('owner_email') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Owner ID number</label>
                        <input type="text" name="owner_id" class="form-control" required
                            value="{{ old('owner_id') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Owner Phone</label>
                        <input type="text" name="owner_phone" class="form-control" required
                            value="{{ old('owner_phone') }}">
                    <div class="mb-3">
                    </div>
                    <div class="alert alert-info">
    <strong>💡 Note:</strong> After admin approval, you'll receive your login password via email.
</div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register Business</button>
        </form>

        <div class="text-center mt-3">
            Already registered? <a href="{{ route('login') }}">Login here</a>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
