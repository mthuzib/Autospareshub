@extends('business.layouts.app')
@section('title', 'Quotations')
@section('content')
    <div class="container mt-4">
        <h3>Generate Quotation</h3>
        <form action="{{ route('business.quotations.store') }}" method="POST">
            @csrf

            {{-- Customer Selection --}}
            <div class="mb-3">
                <label for="customer_type" class="form-label">Customer</label>
                <select id="customer_type" class="form-control" name="customer_type" required>
                    <option value="existing">Select Existing Customer</option>
                    <option value="new">Create New Customer</option>
                </select>
            </div>

            {{-- Existing Customer --}}
            <div id="existing-customer" class="mb-3">
                <label for="user_id" class="form-label">Select Customer</label>
                <select name="user_id" class="form-control">
                    <option value="">-- Choose customer --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->first_name }} {{ $user->last_name }}
                            ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- New Customer Fields --}}
            <div id="new-customer" class="border p-3 mb-3" style="display: none;">
                <h5>Create New Customer</h5>
                <div class="mb-2">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Last Name</label>
                    <input type="text" name="last_name" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="mb-2">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>
            </div>

            {{-- General Description --}}
            <div class="mb-3">
                <label class="form-label">General Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            {{-- Quotation Items --}}
            <div id="items-container">
                <div class="item-group border p-3 mb-3 rounded">
                    <div class="mb-2">
                        <label>Product</label>
                        <select name="items[0][product_id]" class="form-control product-select" required>
                            <option value="">-- Choose Product --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->pivot->price ?? '' }}">
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label>Price (ZMW)</label>
                        <input type="number" name="items[0][price]" class="form-control price-input" step="0.01"
                            required readonly>
                    </div>
                    <div class="mb-2">
                        <label>Quantity</label>
                        <input type="number" name="items[0][quantity]" class="form-control" value="1" min="1"
                            required>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm remove-item mt-2">Remove</button>
                </div>
            </div>

            <button type="button" id="add-item" class="btn btn-secondary btn-sm mb-3">+ Add Another Item</button>
            <button type="submit" class="btn btn-primary">Send Quotation</button>
        </form>
    </div>
    <script>
        // Toggle between existing and new customer
        document.getElementById('customer_type').addEventListener('change', function() {
            if (this.value === 'new') {
                document.getElementById('existing-customer').style.display = 'none';
                document.getElementById('new-customer').style.display = 'block';
            } else {
                document.getElementById('existing-customer').style.display = 'block';
                document.getElementById('new-customer').style.display = 'none';
            }
        });

        // Quotation item handling (same as before)
        let itemIndex = 1;
        const products = @json($products);

        document.getElementById('add-item').addEventListener('click', function() {
            const container = document.getElementById('items-container');
            const itemGroup = document.createElement('div');
            itemGroup.classList.add('item-group', 'border', 'p-3', 'mb-3', 'rounded');

            let productOptions = `<option value="">-- Choose Product --</option>`;
            products.forEach(product => {
                productOptions +=
                    `<option value="${product.id}" data-price="${product.pivot?.price ?? ''}">${product.name}</option>`;
            });

            itemGroup.innerHTML = `
            <div class="mb-2">
                <label>Product</label>
                <select name="items[${itemIndex}][product_id]" class="form-control product-select" required>
                    ${productOptions}
                </select>
            </div>
            <div class="mb-2">
                <label>Price (ZMW)</label>
                <input type="number" name="items[${itemIndex}][price]" class="form-control price-input" step="0.01" required readonly>
            </div>
            <div class="mb-2">
                <label>Quantity</label>
                <input type="number" name="items[${itemIndex}][quantity]" class="form-control" value="1" min="1" required>
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-item mt-2">Remove</button>
        `;

            container.appendChild(itemGroup);
            itemIndex++;
        });

        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('product-select')) {
                const selected = e.target.selectedOptions[0];
                const price = selected.getAttribute('data-price');
                const priceInput = e.target.closest('.item-group').querySelector('.price-input');
                priceInput.value = price;
            }
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('.item-group').remove();
            }
        });
    </script>
@endsection
