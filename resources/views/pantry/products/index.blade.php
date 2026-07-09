@extends('layouts.app')
@section('title','Pantry Products')
@section('content')

<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">
                Pantry Management
            </p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">
                Pantry Products
            </h2>
            <p class="mt-2 text-sm text-slate-500">
                Manage pantry food products and inventory.
            </p>
        </div>
        <a href="{{ route('product.create') }}" class="inline-flex items-center rounded-lg bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700">
            + Add Product
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="p-4 border-b border-slate-200">
            <form method="GET">
                <div class="flex gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Product..." class="flex-1 rounded-lg border border-slate-300 px-4 py-2">
                    <button class="rounded-lg bg-blue-600 px-4 py-2 text-white">Search</button>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase text-slate-500">
                            Image
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase text-slate-500">
                            Product
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase text-slate-500">
                            Price
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase text-slate-500">
                            Stock
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase text-slate-500">
                            Status
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-bold uppercase text-slate-500">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($pantryProducts as $product)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            @if($product->image)
                                <img src="{{ asset('uploads/pantry-products/'.$product->image) }}" class="h-14 w-14 rounded-lg object-cover border">
                            @else
                                <div class="h-14 w-14 rounded-lg bg-slate-100 flex items-center justify-center">
                                    🍔
                                </div>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-900">
                                {{ $product->product_name }}
                            </div>
                            <div class="text-sm text-slate-500">
                                {{ Str::limit($product->description,50) }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="font-semibold text-green-600">
                                ₹ {{ number_format($product->price,2) }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            @if($product->stock_qty <= 10)
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    {{ $product->stock_qty }}
                                </span>
                            @else
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    {{ $product->stock_qty }}
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if($product->status)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('product.edit',$product->id) }}" class="rounded-lg bg-blue-100 px-3 px-3 py-1.5 text-xs text-blue-700 hover:bg-blue-200">
                                    Edit
                                </a>

                                <form action="{{ route('product.destroy',$product->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg bg-red-100 px-3 py-1.5 text-xs text-red-700 hover:bg-red-200"> 
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-slate-500">No Products Found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-4">{{ $pantryProducts->links() }}</div>
    </div>
</div>
@endsection
