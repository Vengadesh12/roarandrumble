@extends('layouts.app')
@section('title','Create Food Order')
@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">
                Pantry Management
            </p>

            <h2 class="mt-1 text-3xl font-bold text-slate-950">
                Create Food Order
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Create customer pantry orders.
            </p>
        </div>

        <a href="{{ route('order.index') }}" class="rounded-lg border border-slate-300 px-4 py-2">
            Back
        </a>
    </div>

    <form method="POST" action="{{ route('order.store') }}">
        @csrf
        <div class="grid gap-6 lg:grid-cols-[1.4fr_0.6fr]">
            <div class="bg-white rounded-xl border p-6">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Customer </label>
                        <select name="customer_id" id="customer_id" class="w-full rounded-lg border border-slate-300 p-3 select2" required>
                            <option value="">Select Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" data-mobile="{{ $customer->contact }}"
                                    data-email="{{ $customer->email }}">
                                    {{ $customer->name }} - {{ $customer->contact }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium">Mobile Number</label>
                        <input type="text" name="mobile" id="mobile" class="w-full rounded-lg border p-3" required>
                    </div>
                </div>

                <div class="mt-6">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-3">Product</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="orderItems">
                            <tr>
                                <td>
                                    <select name="product_id[]" class="product-select w-full border rounded-lg p-2 select2">
                                        <option value="">Select Product</option>
                                        @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                            {{ $product->product_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="number" name="qty[]" value="1" class="qty border rounded-lg p-2 w-20">
                                </td>

                                <td>
                                    <input type="number" name="price[]" class="price border rounded-lg p-2 w-24">
                                </td>

                                <td>
                                    <input type="number" name="subtotal[]" class="subtotal border rounded-lg p-2 w-28" readonly>
                                </td>

                                <td>
                                    <button type="button"  class="removeRow text-red-600">
                                        ✕
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <button type="button" id="addRow"  class="mt-4 rounded-lg bg-blue-600 px-4 py-2 text-white">
                        + Add
                    </button>
                </div>
            </div>

            <div>
                <div class="bg-white rounded-xl border p-6">
                    <h3 class="font-bold text-lg">Order Summary</h3>
                    <div class="mt-5">
                        <div class="flex justify-between">
                            <span> Grand Total</span>
                            <span id="grandTotalText" class="font-bold text-xl text-green-600">
                                ₹0.00
                            </span>
                        </div>
                    </div>

                    <input type="hidden" id="grand_total" name="grand_total">
                    <button type="submit" class="w-full mt-5 bg-orange-600 text-white py-3 rounded-lg">
                        Save
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const orderItems = document.getElementById('orderItems');
            const addRowBtn = document.getElementById('addRow');
            
            $('.select2').select2();
            
            $('#mobile').on('keyup', function() {
                let entered = $(this).val().trim();
    
                let found = false;
                $('#customer_id option').each(function() {
                    let mobile = String($(this).data('mobile'));
                    if (mobile.startsWith(entered)) {
                        $('#customer_id')
                            .val($(this).val())
                            .trigger('change');
                        found = true;
                        return false;
                    }
                });
            });

            // document.getElementById('customer_id').addEventListener('change', function () {
            //     const selectedOption = this.options[this.selectedIndex];
            //     document.getElementById('mobile').value = selectedOption.getAttribute('data-mobile') || '';
            // });
            
            $('#customer_id').on('change', function () {
                let mobile = $(this).find(':selected').data('mobile') || '';
                $('#mobile').val(mobile);
            });

            // Calculate Total
            function calculateTotal() {
                let grandTotal = 0;
                document.querySelectorAll('#orderItems tr').forEach(row => {
                    const qty = parseFloat(row.querySelector('.qty').value) || 0;
                    const price = parseFloat(row.querySelector('.price').value) || 0;
                    const subtotal = qty * price;
                    row.querySelector('.subtotal').value = subtotal.toFixed(2);
                    grandTotal += subtotal;
                });

                document.getElementById('grandTotalText').innerHTML = '₹ ' + grandTotal.toFixed(2);
                document.getElementById('grand_total').value = grandTotal.toFixed(2);
            }

            // Product Selection
            // orderItems.addEventListener('change', function (e) {
            //     if (e.target.classList.contains('product-select')) {
            //         const selected = e.target.options[e.target.selectedIndex];
            //         const price = selected.getAttribute('data-price') || 0;
            //         const row = e.target.closest('tr');
            //         row.querySelector('.price').value = price;
            //         calculateTotal();
            //     }

            //     if (e.target.classList.contains('qty') || e.target.classList.contains('price')) {
            //         calculateTotal();
            //     }
            // });
            
            $(document).on('change', '.product-select', function () {
                let price = $(this).find(':selected').data('price') || 0;
                let row = $(this).closest('tr');
                row.find('.price').val(price);
                calculateTotal();
            });

            // Instant calculation while typing
            // orderItems.addEventListener('input', function (e) {
            //     if (e.target.classList.contains('qty') || e.target.classList.contains('price')) {
            //         calculateTotal();
            //     }
            // });
            
            $(document).on('keyup change', '.qty, .price', function () {
                calculateTotal();
            });

            // Add New Row
            // addRowBtn.addEventListener('click', function () {
            //     const firstRow = document.querySelector('#orderItems tr');
            //     const clone = firstRow.cloneNode(true);
            //     clone.querySelector('.product-select').selectedIndex = 0;
            //     clone.querySelector('.qty').value = 1;
            //     clone.querySelector('.price').value = '';
            //     clone.querySelector('.subtotal').value = '';

            //     orderItems.appendChild(clone);
            // });
            
            addRowBtn.addEventListener('click', function () {
                let newRow = `
                <tr>
                    <td>
                        <select name="product_id[]" class="product-select w-full border rounded-lg p-2 select2">
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-price="{{ $product->price }}">
                                    {{ $product->product_name }}
                                </option>
                            @endforeach
                        </select>
                    </td>
            
                    <td>
                        <input type="number" name="qty[]" value="1"
                            class="qty border rounded-lg p-2 w-20">
                    </td>
            
                    <td>
                        <input type="number" name="price[]"
                            class="price border rounded-lg p-2 w-24">
                    </td>
            
                    <td>
                        <input type="number" name="subtotal[]"
                            class="subtotal border rounded-lg p-2 w-28"
                            readonly>
                    </td>
            
                    <td>
                        <button type="button"
                            class="removeRow text-red-600">
                            ✕
                        </button>
                    </td>
                </tr>
                `;
            
                $('#orderItems').append(newRow);
            
                $('#orderItems .select2').last().select2({
                    width: '100%'
                });
            
            });

            // Remove Row
            orderItems.addEventListener('click', function (e) {
                if (e.target.classList.contains('removeRow')) {
                    const rows = document.querySelectorAll('#orderItems tr');
                    if (rows.length > 1) {
                        e.target.closest('tr').remove();
                        calculateTotal();
                    }
                }
            });
            calculateTotal();
        });
    </script>
@endpush
