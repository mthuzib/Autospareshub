<div class="container mt-4">
    <h2>Request a Quotation</h2>

    @if ($errors->any())
        <div class="alert alert-danger">Please fix the following errors:
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('quotations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="item_name" class="form-label">Item Name</label>
            <input type="text" name="item_name" id="item_name" class="form-control" required
                value="{{ old('item_name') }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description (optional)</label>
            <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="attachments" class="form-label">Attachments (optional)</label>
            <input type="file" name="attachments[]" multiple class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Submit Request</button>
    </form>
</div>
