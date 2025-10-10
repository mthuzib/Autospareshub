@extends('business.layouts.app')
@section('title', 'Create Order')
@section('content')
    <div class="container mt-5">
        <h2 class="mb-4">Create New Order</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('business.orders.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="customer_id" class="form-label">Select Customer</label>
                <select name="customer_id" id="customer_id" class="form-select" required>
                    <option value="">-- Choose Customer --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->first_name }} {{ $customer->last_name }}
                            ({{ $customer->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <h5 class="mt-4 mb-3">Order Items</h5>
            <table class="table table-bordered" id="itemsTable">
                <thead class="table-light">
                    <tr>
                        <th>Product/Service</th>
                        <th>Quantity</th>
                        <th>Unit Price (ZMW)</th>
                        <th>Subtotal (ZMW)</th>
                        <th><button type="button" class="btn btn-sm btn-success" onclick="addRow()">Add Item</button></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select name="items[0][product_id]" class="form-select product-select" required
                                onchange="setPriceAndSubtotal(this)">
                                <option value="">-- Select --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->pivot->price }}">
                                        {{ $product->name }} (ZMW {{ number_format($product->pivot->price, 2) }})
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" name="items[0][quantity]" class="form-control quantity" min="1"
                                value="1" onchange="updateSubtotal(this)" required></td>
                        <td><input type="number" name="items[0][unit_price]" class="form-control unit-price" step="0.01"
                                min="0" required readonly></td>
                        <td><input type="text" class="form-control subtotal" readonly></td>
                        <td></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                        <td><input type="text" id="totalAmount" class="form-control" readonly></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

            {{-- Payment Method Section --}}
            <h5 class="mt-4 mb-3">Payment Method</h5>
            <div class="mb-3">
                <select name="payment_method" id="payment_method" class="form-select" required>
                    <option value="">-- Choose Payment Method --</option>
                    <option value="cash">Cash</option>
                    <option value="mobile_money">Mobile Money</option>
                </select>
            </div>

            {{-- Mobile Money Phone Number --}}
            <div id="mobile_money_section" class="mb-3" style="display: none;">
                <label for="phone_number" class="form-label">Mobile Money Phone Number</label>
                <input type="text" name="phone_number" id="phone_number" class="form-control"
                    placeholder="e.g. 097xxxxxxx">
            </div>

            <button type="submit" class="btn btn-primary mt-3">Submit Order</button>
        </form>
    </div>

    <script>
        let rowCount = 1;

        function addRow() {
            const table = document.getElementById('itemsTable').getElementsByTagName('tbody')[0];
            const newRow = table.insertRow();

            newRow.innerHTML = `
            <td>
                <select name="items[${rowCount}][product_id]" class="form-select product-select" onchange="setPriceAndSubtotal(this)" required>
                    <option value="">-- Select --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->pivot->price }}">
                            {{ $product->name }} (ZMW {{ number_format($product->pivot->price, 2) }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" name="items[${rowCount}][quantity]" class="form-control quantity" min="1" value="1" onchange="updateSubtotal(this)" required></td>
            <td><input type="number" name="items[${rowCount}][unit_price]" class="form-control unit-price" step="0.01" min="0" readonly required></td>
            <td><input type="text" class="form-control subtotal" readonly></td>
            <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Remove</button></td>
        `;

            rowCount++;
        }

        function removeRow(button) {
            const row = button.closest('tr');
            row.remove();
            updateTotal();
        }

        function setPriceAndSubtotal(select) {
            const price = parseFloat(select.options[select.selectedIndex].dataset.price || 0);
            const row = select.closest('tr');
            const priceInput = row.querySelector('.unit-price');
            const quantityInput = row.querySelector('.quantity');
            const subtotalInput = row.querySelector('.subtotal');

            priceInput.value = price.toFixed(2);
            const qty = parseInt(quantityInput.value) || 0;
            subtotalInput.value = (qty * price).toFixed(2);

            updateTotal();
        }

        function updateSubtotal(input) {
            const row = input.closest('tr');
            const qty = parseInt(input.value) || 0;
            const price = parseFloat(row.querySelector('.unit-price').value) || 0;
            const subtotalInput = row.querySelector('.subtotal');
            subtotalInput.value = (qty * price).toFixed(2);

            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            document.querySelectorAll('.subtotal').forEach(el => {
                total += parseFloat(el.value) || 0;
            });
            document.getElementById('totalAmount').value = total.toFixed(2);
        }

        // Toggle Mobile Money phone input
        document.getElementById('payment_method').addEventListener('change', function() {
            if (this.value === 'mobile_money') {
                document.getElementById('mobile_money_section').style.display = 'block';
                document.getElementById('phone_number').setAttribute('required', 'required');
            } else {
                document.getElementById('mobile_money_section').style.display = 'none';
                document.getElementById('phone_number').removeAttribute('required');
            }
        });
    </script>
@endsection
