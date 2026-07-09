@extends('layouts.app')
@section('title','Add Pantry Product')
@section('content')
<div class="mx-auto max-w-6xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">
                Pantry Management
            </p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">
                Add Product
            </h2>
            <p class="mt-2 text-sm text-slate-500">
                Add food products available for pantry orders.
            </p>
        </div>

        <a href="{{ route('product.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold">
            Back
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-2">Product Name</label>
                    <input type="text" name="product_name" id="product_name" class="w-full rounded-lg border border-slate-300 p-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Description</label>
                    <textarea name="description" rows="4" class="w-full rounded-lg border border-slate-300 p-3"></textarea>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Price</label>
                        <input type="number" step="0.01" name="price" id="price" class="w-full rounded-lg border border-slate-300 p-3" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Stock Quantity </label>
                        <input type="number" name="stock_qty" class="w-full rounded-lg border border-slate-300 p-3" required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2"> Product Image </label>
                    <input type="file" name="image" id="image"  class="w-full rounded-lg border border-slate-300 p-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Status </label>
                    <select name="status"  class="w-full rounded-lg border border-slate-300 p-3">
                        <option value="">Select option</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <button class="w-75 rounded-lg bg-green-600 py-3 px-4 font-semibold text-white hover:bg-green-700">
                   Save
                </button>
            </form>
        </div>
        <div>
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold">Product Preview</h3>
                <div class="mt-4">
                    <img id="previewImage"src="https://placehold.co/400x250" class="w-full rounded-lg">
                </div>

                <div class="mt-4">
                    <h4 id="previewName" class="font-bold text-lg">Product Name</h4>
                    <p id="previewPrice" class="text-orange-600 font-semibold">₹0.00</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    <script>
        $('#product_name').on('keyup', function () {
            $('#previewName').text($(this).val());
        });

        $('#price').on('keyup', function () {
            $('#previewPrice').text('₹' + $(this).val());
        });

        $('#image').on('change', function(e) {
            let reader = new FileReader();
            reader.onload = function(event) {
                $('#previewImage').attr('src', event.target.result);
            }
            reader.readAsDataURL(e.target.files[0]);
        });
    </script>
@endpush
