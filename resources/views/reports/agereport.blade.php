@extends('layouts.app')

@section('title', 'Age Report')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-fuchsia-600">Reports Module</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Age Report</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">View customer and child records grouped by age type from the customer children list.</p>
        </div>

        <form method="GET" action="{{ route('agereport') }}" class="flex items-center gap-4 rounded-lg border border-slate-200 bg-white p-3 shadow-sm">
            <div class="flex-1">
                <label for="category" class="sr-only">Select category</label>
                <select id="category" name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-fuchsia-500 focus:outline-none focus:ring-2 focus:ring-fuchsia-100 select2">
                    <option value="all" {{ $selectedCategory === 'all' ? 'selected' : '' }}>All Categories</option>
                    <option value="below_2" {{ $selectedCategory === 'below_2' ? 'selected' : '' }}>Below 2 year</option>
                    <option value="above_2" {{ $selectedCategory === 'above_2' ? 'selected' : '' }}>Above 2 year</option>
                    <option value="adult" {{ $selectedCategory === 'adult' || $selectedCategory === 'adults' ? 'selected' : '' }}>Adult</option>
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-fuchsia-600 px-4 py-2 text-sm font-semibold text-white hover:bg-fuchsia-700">Apply</button>
        </form>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4">
            <h3 class="text-lg font-semibold text-slate-950">Customer Children by Age Type</h3>
        </div>

        <div class="space-y-6 p-4">
            @php
                $orderedTypes = ['below_2', 'above_2', 'adult', 'adults', 'unknown'];
            @endphp

            @if($selectedCategory === 'all')
                @foreach($orderedTypes as $type)
                    @if(!isset($childrenByType[$type]) || $childrenByType[$type]->isEmpty())
                        @continue
                    @endif

                    <section class="rounded-lg border border-slate-200">
                        <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
                            <h4 class="text-sm font-semibold uppercase tracking-wide text-slate-700">{{ $typeLabels[$type] ?? ucfirst(str_replace('_', ' ', $type)) }}</h4>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-white text-xs uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Customer</th>
                                        <th class="px-4 py-3 text-left">Child Name</th>
                                        <th class="px-4 py-3 text-left">Age</th>
                                        <th class="px-4 py-3 text-left">Date of Birth</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white">
                                    @foreach($childrenByType[$type] as $child)
                                        <tr>
                                            <td class="px-4 py-4">
                                                <div class="font-semibold text-slate-950">{{ $child->customer?->name ?? 'N/A' }}</div>
                                                <div class="text-xs text-slate-500">{{ $child->customer?->contact ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 font-medium text-slate-700">{{ $child->name }}</td>
                                            <td class="px-4 py-4">{{ $child->age ?? '-' }}</td>
                                            <td class="px-4 py-4">{{ optional($child->date_of_birth)->format('d M Y') ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endforeach
            @elseif(isset($childrenByType[$selectedCategory]) && !$childrenByType[$selectedCategory]->isEmpty())
                <section class="rounded-lg border border-slate-200">
                    <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
                        <h4 class="text-sm font-semibold uppercase tracking-wide text-slate-700">{{ $typeLabels[$selectedCategory] ?? ucfirst(str_replace('_', ' ', $selectedCategory)) }}</h4>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-white text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-4 py-3 text-left">Customer</th>
                                    <th class="px-4 py-3 text-left">Child Name</th>
                                    <th class="px-4 py-3 text-left">Age</th>
                                    <th class="px-4 py-3 text-left">Date of Birth</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach($childrenByType[$selectedCategory] as $child)
                                    <tr>
                                        <td class="px-4 py-4">
                                            <div class="font-semibold text-slate-950">{{ $child->customer?->name ?? 'N/A' }}</div>
                                            <div class="text-xs text-slate-500">{{ $child->customer?->contact ?? '-' }}</div>
                                        </td>
                                        <td class="px-4 py-4 font-medium text-slate-700">{{ $child->name }}</td>
                                        <td class="px-4 py-4">{{ $child->age ?? '-' }}</td>
                                        <td class="px-4 py-4">{{ optional($child->date_of_birth)->format('d M Y') ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @else
                <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                    No child records found for this category.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.jQuery && jQuery().select2) {
            $('#category').select2({
                placeholder: 'Select category',
                allowClear: true,
                width: '100%',
                minimumResultsForSearch: 0,
                dropdownAutoWidth: false,
                dropdownParent: $('#category').closest('form')
            });

            // Update the search field placeholder when opened
            $(document).on('select2:open', function() {
                $('.select2-container--open .select2-search__field').attr('placeholder', 'Search category');
            });
        }
    });
</script>
@endpush
