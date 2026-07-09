@extends(auth('staff')->check() ? 'layouts.staff' : 'layouts.app')
@section('title', 'Customer & Billing')
@section('content')
@php
$isStaff = auth('staff')->check();
@endphp
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Customer Entry</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Create Customer & Bill</h2>
            <p class="mt-2 max-w-3xl text-sm text-slate-500">Create the family profile, add children dynamically,
                generate each child QR code, collect payment, and create the invoice in one flow.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route($isStaff ? 'staff.billing.index' : 'billing.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Invoices</a>
            <a href="{{ route($isStaff ? 'staff.dashboard' : 'customer.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{
                $isStaff ? 'Dashboard' : 'Customers' }}</a>
        </div>
    </div>

    @if($errors->any())
    <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-800">{{ $errors->first() }}
    </div>
    @endif

    @if(session('success'))
    <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">{{
        session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-800">{{ session('error') }}
    </div>
    @endif

    <form method="POST" action="{{ route($isStaff ? 'staff.customer.store' : 'customer.store') }}"
        id="customerBillingForm" class="grid gap-6 xl:grid-cols-[1.05fr_0.95fr]">
        @csrf

        <section class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 p-5">
                    <h3 class="text-lg font-semibold text-slate-950">Customer Details</h3>
                </div>

                <div class="grid gap-5 p-5 md:grid-cols-2">
                    <div>
                        <label for="contact" class="mb-1 block text-sm font-medium text-slate-700">Phone Number</label>
                        <input type="text" inputmode="numeric" name="contact" id="contact" value="{{ old('contact') }}"
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            required>
                    </div>
                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Customer Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            required>
                    </div>
                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="children_count" class="mb-1 block text-sm font-medium text-slate-700">Number of Children</label>
                        <input type="number" min="0" max="20" name="children_count" id="children_count"
                            value="{{ old('children_count', 0) }}"
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">
                            Above 2 years
                        </label>

                        <input type="number"
                            min="0"
                            max="20"
                            name="above_2_years"
                            id="above_2_years"
                            value="{{ old('above_2_years', 0) }}"
                            class="w-full rounded-lg border border-slate-300 p-3"
                            required>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Below 2 years</label>
                        <input type="number" min="0" max="20" name="below_2_years" id="below_2_years"
                            value="{{ old('below_2_years', 0) }}"
                            class="w-full rounded-lg border border-slate-300 p-3" required>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Adults</label>
                        <input type="number" min="0" max="20" name="adults_count" id="adults_count"
                            value="{{ old('adults_count', 0) }}"
                            class="w-full rounded-lg border border-slate-300 p-3" required>
                    </div>
                    <div class="md:col-span-2">
                        <label for="address" class="mb-1 block text-sm font-medium text-slate-700">Address</label>
                        <textarea name="address" id="address" rows="3"
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('address') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 p-5">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-950">Children Details</h3>
                        <p class="text-sm text-slate-500">Sections are generated from the children count.</p>
                    </div>
                    <span id="childrenCounter"
                        class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">0 children</span>
                </div>

                <div id="childrenRepeater" class="space-y-4 p-5"></div>
            </div>

            <div id="above2Section" class="hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 p-5">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-950">Above 2 Years Details</h3>
                        <p class="text-sm text-slate-500">Sections are generated from the "Above 2 years" count.</p>
                    </div>
                    <span id="above2Counter"
                        class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">0 children</span>
                </div>

                <div id="above2Repeater" class="space-y-4 p-5"></div>
            </div>

            <div id="below2Section" class="hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 p-5">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-950">Below 2 Years Details</h3>
                        <p class="text-sm text-slate-500">Sections are generated from the "Below 2 years" count.</p>
                    </div>
                    <span id="below2Counter"
                        class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">0 children</span>
                </div>

                <div id="below2Repeater" class="space-y-4 p-5"></div>
            </div>

            <div id="adultsSection" class="hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-200 p-5">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-950">Adult Details</h3>
                        <p class="text-sm text-slate-500">Sections are generated from the "Adults" count.</p>
                    </div>
                    <span id="adultsCounter"
                        class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">0 adults</span>
                </div>

                <div id="adultsRepeater" class="space-y-4 p-5"></div>
            </div>
        </section>

        <aside class="space-y-6">
            <div id="returningCustomerPanel"
                class="hidden rounded-lg border border-blue-200 bg-blue-50 p-5 text-sm text-blue-800">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="font-semibold text-slate-950" id="returningCustomerTitle"></div>
                        <div class="text-slate-700" id="returningCustomerDescription"></div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="returningCustomerViewBtn"
                            class="hidden rounded-full bg-white px-3 py-1 text-xs font-semibold text-blue-700 shadow-sm hover:bg-slate-100">
                            View History
                        </button>
                    </div>
                </div>
                <div class="mt-4 text-slate-700" id="returningCustomerMeta"></div>
                <div id="returningCustomerHistoryModal" class="fixed inset-0 z-[9999] hidden bg-slate-950/70 p-4">
                    <div class="mx-auto max-w-3xl max-h-[calc(100vh-4rem)] overflow-hidden rounded-3xl bg-white text-slate-900 shadow-2xl flex flex-col">
                        <div class="flex items-center justify-between border-b border-slate-200 p-5">
                            <div>
                                <h3 class="text-lg font-semibold">Previous Visit History</h3>
                                <p class="text-sm text-slate-500">Showing only past visits for this customer.</p>
                            </div>
                            <button type="button" id="closeReturningCustomerHistoryModal"
                                class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                                Close
                            </button>
                        </div>
                        <div class="space-y-4 p-5 overflow-y-auto scrollbar-thin scrollbar-thumb-slate-300 scrollbar-track-slate-100" style="max-height: calc(100vh - 9rem);">
                            <div class="grid gap-4 md:grid-cols-3">
                                <div><strong>Customer:</strong> <span id="historyModalCustomerName"></span></div>
                                <div><strong>Phone:</strong> <span id="historyModalCustomerPhone"></span></div>
                                <div><strong>Total Visits:</strong> <span id="historyModalCustomerVisitsCount"></span></div>
                            </div>
                            <div class="grid gap-4 md:grid-cols-2 mt-4 text-sm text-slate-700">
                                <div><strong>Package:</strong> <span id="historyModalCustomerPackage"></span></div>
                                <div><strong>Children:</strong> <span id="historyModalCustomerChildren"></span></div>
                            </div>
                            <div class="mt-4 text-sm text-slate-700">
                                <div class="font-semibold">Children Details</div>
                                <div class="overflow-x-auto mt-2">
                                    <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
                                        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-600">
                                            <tr>
                                                <th class="px-4 py-3">Child Name</th>
                                                <th class="px-4 py-3">DOB</th>
                                                <th class="px-4 py-3">Age</th>
                                                <th class="px-4 py-3">Package</th>
                                            </tr>
                                        </thead>
                                        <tbody id="historyModalCustomerChildrenDetails" class="divide-y divide-slate-200"></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="overflow-x-auto mt-4">
                                <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
                                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-600">
                                        <tr>
                                            <th class="px-4 py-3">Visit Date</th>
                                            <th class="px-4 py-3">Children</th>
                                            <th class="px-4 py-3">Package</th>
                                            <th class="px-4 py-3">Remaining Time</th>
                                        </tr>
                                    </thead>
                                    <tbody id="historyModalCustomerVisits" class="divide-y divide-slate-200"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 p-5">
                    <h3 class="text-lg font-semibold text-slate-950">Billing</h3>
                    <p class="text-sm text-slate-500">The newly created customer is selected automatically when the form
                        is submitted.</p>
                </div>

                <div class="space-y-5 p-5">
                    <div>
                        <label for="billing_customer_preview"
                            class="mb-1 block text-sm font-medium text-slate-700">Customer</label>
                        <select id="billing_customer_preview" class="searchable-select sr-only"
                            data-search-placeholder="Search customer by name or phone">
                            <option data-search="new customer from this form">New customer from this form</option>
                            @foreach($customers as $customer)
                            <option
                                data-search="{{ \Illuminate\Support\Str::lower($customer->name . ' ' . $customer->contact) }}">
                                {{ $customer->name }} - {{ $customer->contact }}
                            </option>
                            @endforeach
                        </select>
                    </div>


                    <div>
                        <label for="package_id" class="mb-1 block text-sm font-medium text-slate-700">Play Session</label>
                        <select id="package_id" name="package_id" class="searchable-select sr-only"
                            data-search-placeholder="Search play session" required>
                            <option value="">Select play session</option>
                            @foreach($packages as $package)
                            <option value="{{ $package->id }}" data-name="{{ $package->name }}"
                                data-duration="{{ $package->duration }}" data-price="{{ $package->price }}"
                                data-search="{{ \Illuminate\Support\Str::lower($package->name . ' ' . $package->duration . ' min ' . $package->price) }}"
                                {{ old('package_id')==$package->id ? 'selected' : '' }}>
                                {{ $package->name }} - {{ $package->duration }} min - Rs. {{
                                number_format($package->price, 2) }}
                            </option>
                            @endforeach
                            <!--<option value="socks_only">Socks Only</option>-->
                        </select>
                    </div>
                    <div id="above2yearDiv" class="hidden">
                        <label for="package_id_abv_2_yr"
                            class="mb-1 block text-sm font-medium text-slate-700">
                            Above 2 year
                        </label>

                        <select id="package_id_abv_2_yr" name="package_id_above_2" class="searchable-select sr-only" required>
                            <option value="">Select above 2 year</option>
                            @foreach($packages as $package)
                            <option value="{{ $package->id }}"
                                data-name="{{ $package->name }}"
                                data-duration="{{ $package->duration }}"
                                data-price="{{ $package->price }}"
                                data-search="{{ \Illuminate\Support\Str::lower($package->name . ' ' . $package->duration . ' min ' . $package->price) }}"
                                {{ old('package_id_above_2')==$package->id ? 'selected' : '' }}>
                                {{ $package->name }} - {{ $package->duration }} min - Rs. {{ number_format($package->price, 2) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div id="below2yearDiv" class="hidden">
                        <label for="package_id_blw_2_yr" class="mb-1 block text-sm font-medium text-slate-700">Below 2 year</label>
                        <select id="package_id_blw_2_yr" name="package_id_below_2" class="searchable-select sr-only" required>
                            <option value="">Select below 2 year</option>
                            @foreach($packages as $package)
                            <option value="{{ $package->id }}"
                                data-name="{{ $package->name }}"
                                data-duration="{{ $package->duration }}"
                                data-price="{{ $package->price }}"
                                data-search="{{ \Illuminate\Support\Str::lower($package->name . ' ' . $package->duration . ' min ' . $package->price) }}"
                                {{ old('package_id_below_2')==$package->id ? 'selected' : '' }}>
                                {{ $package->name }} - {{ $package->duration }} min - Rs. {{ number_format($package->price, 2) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div id="handleadultdiv" class="hidden">
                        <label for="package_adult_id" class="mb-1 block text-sm font-medium text-slate-700">Adult</label>
                        <select id="package_adult_id" name="package_id_adult" class="searchable-select sr-only" required>
                            <option value="">Select adult</option>
                            @foreach($packages as $package)
                            <option value="{{ $package->id }}"
                                data-name="{{ $package->name }}"
                                data-duration="{{ $package->duration }}"
                                data-price="{{ $package->price }}"
                                data-search="{{ \Illuminate\Support\Str::lower($package->name . ' ' . $package->duration . ' min ' . $package->price) }}"
                                {{ old('package_id_adult')==$package->id ? 'selected' : '' }}>
                                {{ $package->name }} - {{ $package->duration }} min - Rs. {{ number_format($package->price, 2) }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-2">
                        <h4 class="font-semibold text-slate-700">Extra Packages</h4>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700"> Package Name 1</label>
                        <input type="text" id="extra_package_name_1" name="extra_package_name_1" class="w-full rounded-lg border border-slate-300 p-3">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label>Price 1</label>
                            <input type="number" id="extra_package_price_1" name="extra_package_price_1" value="0" min="0" step="0.01" class="w-full rounded-lg border border-slate-300 p-3">
                        </div>

                        <div>
                            <label>Qty 1</label>
                            <input type="number" id="extra_package_qty_1" name="extra_package_qty_1" value="0" min="0" class="w-full rounded-lg border border-slate-300 p-3">
                        </div>
                    </div>
                    <div>
                        <label>Package Name 2</label>
                        <input type="text" id="extra_package_name_2" name="extra_package_name_2" class="w-full rounded-lg border border-slate-300 p-3">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label>Price 2</label>
                            <input type="number" id="extra_package_price_2" name="extra_package_price_2" value="0" min="0" step="0.01" class="w-full rounded-lg border border-slate-300 p-3">
                        </div>

                        <div>
                            <label>Qty 2</label>
                            <input type="number" id="extra_package_qty_2" name="extra_package_qty_2" value="0" min="0" class="w-full rounded-lg border border-slate-300 p-3">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="discount_percent" class="mb-1 block text-sm font-medium text-slate-700">Discount (%)</label>
                            <input id="discount_percent" name="discount_percent" type="number" min="0" max="100"
                                step="0.01" value="{{ old('discount_percent', 0) }}"
                                class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Payment Method <span class="text-danger">*</span></label>
                            <select name="payment_mode" id="payment_mode" class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" required>
                                <option value="cash" {{ old('payment_mode')==='cash' ? 'selected' : '' }}>Cash</option>
                                <option value="upi" {{ old('payment_mode')==='upi' ? 'selected' : '' }}>UPI</option>
                                <option value="card" {{ old('payment_mode')==='card' ? 'selected' : '' }}>Card</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">
                                GST (%)
                            </label>

                            <input type="number" id="gst_percentage" name="gst_percentage" value="0" step="0.01"
                                class="w-full rounded-lg border border-slate-300 p-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">
                                Redeem Points
                            </label>

                            <input type="number" id="redeemed_points" name="redeemed_points" value="0" min="0"
                                class="w-full rounded-lg border border-slate-300 p-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Adult Socks Price</label>
                            <input type="number" id="adult_socks_price" name="adult_socks_price" value="0" min="0" step="0.01" class="w-full rounded-lg border border-slate-300 p-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Adult Socks Qty </label>
                            <input type="number" id="adult_socks_qty" name="adult_socks_qty" value="0" min="0" class="w-full rounded-lg border border-slate-300 p-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Kids Socks Price</label>
                            <input type="number" id="kids_socks_price" name="kids_socks_price" value="0" min="0" step="0.01" class="w-full rounded-lg border border-slate-300 p-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Kids Socks Qty</label>
                            <input type="number" id="kids_socks_qty" name="kids_socks_qty" value="0" min="0" class="w-full rounded-lg border border-slate-300 p-3">
                        </div>
                    </div>

                    <div>
                        <label for="billing_notes" class="mb-1 block text-sm font-medium text-slate-700">Notes</label>
                        <textarea id="billing_notes" name="billing_notes" rows="3" class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('billing_notes') }}</textarea>
                    </div>

                    <div class="grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Session</span>
                            <span id="previewSession" class="font-semibold text-slate-900">-</span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Pricing</span>
                            <span id="previewPrice" class="font-semibold text-slate-900">Rs. 0.00</span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Discount</span>
                            <span id="previewDiscount" class="font-semibold text-amber-700">Rs. 0.00</span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">GST</span>
                            <span id="previewGST" class="font-semibold text-blue-700">
                                Rs. 0.00
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Points Redeemed</span>
                            <span id="previewPoints" class="font-semibold text-red-700">
                                Rs. 0.00
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span>Children</span>
                            <span id="previewChildren">0</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Session Amount</span>
                            <span id="previewSessionAmount">Rs. 0.00</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Above 2 yrs Package</span>
                            <span id="previewAbove2">Rs. 0.00</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Below 2 yrs Package</span>
                            <span id="previewBelow2">Rs. 0.00</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Adults Package</span>
                            <span id="previewAdults">Rs. 0.00</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Adult Socks</span>
                            <span id="previewAdultSocks">Rs. 0.00</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Kids Socks</span>
                            <span id="previewKidsSocks">Rs. 0.00</span>
                        </div>

                        <div class="flex justify-between border-t border-slate-200 pt-3 text-lg font-bold"><span>Total
                                Amount</span><span id="previewTotal" class="text-emerald-700">Rs. 0.00</span></div>
                    </div>

                    <button type="submit"
                        class="w-full rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                        Create Customer, Bill & Invoice
                    </button>
                </div>
            </div>
        </aside>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const oldChildren = @json(old('children', []));
        const oldAbove2 = @json(old('above_2_years_children', []));
        const oldBelow2 = @json(old('below_2_years_children', []));
        const oldAdults = @json(old('adults', []));

        const mobileInput = document.getElementById('contact');
        const countInput = document.getElementById('children_count');
        const repeater = document.getElementById('childrenRepeater');
        const childrenCounter = document.getElementById('childrenCounter');

        const above2Input = document.getElementById('above_2_years');
        const above2Repeater = document.getElementById('above2Repeater');
        const above2Counter = document.getElementById('above2Counter');
        const above2Section = document.getElementById('above2Section');
        const above2yearDiv = document.getElementById('above2yearDiv');

        const below2Input = document.getElementById('below_2_years');
        const below2Repeater = document.getElementById('below2Repeater');
        const below2Counter = document.getElementById('below2Counter');
        const below2Section = document.getElementById('below2Section');
        const below2yearDiv = document.getElementById('below2yearDiv');

        const adultsInput = document.getElementById('adults_count');
        const adultsRepeater = document.getElementById('adultsRepeater');
        const adultsCounter = document.getElementById('adultsCounter');
        const adultsSection = document.getElementById('adultsSection');
        const adultsDiv = document.getElementById('handleadultdiv');

        const packageSelect = document.getElementById('package_id');
        const packageSelect1 = document.getElementById('package_id_abv_2_yr');
        const packageSelect2 = document.getElementById('package_id_blw_2_yr');
        const packageSelect3 = document.getElementById('package_adult_id');
        const discountInput = document.getElementById('discount_percent');
        const customerPreviewSelect = document.getElementById('billing_customer_preview');
        const panel = document.getElementById('returningCustomerPanel');
        const title = document.getElementById('returningCustomerTitle');
        const meta = document.getElementById('returningCustomerMeta');
        const viewDetailsBtn = document.getElementById('returningCustomerViewBtn');
        const historyModal = document.getElementById('returningCustomerHistoryModal');
        const historyModalCustomerName = document.getElementById('historyModalCustomerName');
        const historyModalCustomerPhone = document.getElementById('historyModalCustomerPhone');
        const historyModalCustomerPackage = document.getElementById('historyModalCustomerPackage');
        const historyModalCustomerChildren = document.getElementById('historyModalCustomerChildren');
        const historyModalCustomerChildrenDetails = document.getElementById('historyModalCustomerChildrenDetails');
        const historyModalCustomerVisitsCount = document.getElementById('historyModalCustomerVisitsCount');
        const historyModalCustomerVisits = document.getElementById('historyModalCustomerVisits');
        const closeHistoryModalBtn = document.getElementById('closeReturningCustomerHistoryModal');
        let lookupTimer = null;
        let customerPoints = 0;

        function money(value) {
            return 'Rs. ' + Number(value || 0).toFixed(2);
        }

        function ageFromDob(dob) {
            if (!dob) return '';
            const birthDate = new Date(dob + 'T00:00:00');
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            return Math.max(age, 0);
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [char]));
        }

        // ---------- Children (existing) ----------
        function childTemplate(index, child = {}) {
            return `
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4" data-child-row>
                <div class="mb-4 flex items-center justify-between">
                    <h4 class="font-semibold text-slate-950">Child ${index + 1}</h4>
                    <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-500">QR generated after save</span>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Child Name</label>
                        <input type="text" name="children[${index}][name]" value="${escapeHtml(child.name || '')}" class="w-full rounded-lg border border-slate-300 p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Date of Birth</label>
                        <input type="date" name="children[${index}][date_of_birth]" value="${escapeHtml(child.date_of_birth || '')}" class="child-dob w-full rounded-lg border border-slate-300 p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Age</label>
                        <input type="number" name="children[${index}][age]" value="${escapeHtml(child.age || '')}" class="child-age w-full rounded-lg border border-slate-300 bg-slate-100 p-3 text-sm" readonly required>
                    </div>
                </div>
            </div>
        `;
        }

        function bindDobCalculators() {
            repeater.querySelectorAll('[data-child-row]').forEach(row => {
                const dob = row.querySelector('.child-dob');
                const age = row.querySelector('.child-age');
                const updateAge = () => age.value = ageFromDob(dob.value);
                dob.addEventListener('change', updateAge);
                updateAge();
            });
        }

        function renderChildren(children = []) {
            repeater.innerHTML = '';
            children.forEach((child, index) => {
                repeater.insertAdjacentHTML('beforeend', childTemplate(index, child));
            });
            childrenCounter.textContent = children.length + (children.length === 1 ? ' child' : ' children');
            bindDobCalculators();
        }

        // ---------- Generic repeater manager (used by Above 2 / Below 2 / Adults) ----------
        function manageRepeaterRows(repeaterEl, counterEl, sectionEl, rawValue, templateFn, singularLabel, pluralLabel, rowSelector = '[data-row]') {
            let count = parseInt(rawValue, 10);
            if (isNaN(count) || count < 0) count = 0;
            if (count > 20) count = 20;

            const rows = repeaterEl.querySelectorAll(rowSelector);
            const currentCount = rows.length;

            if (count > currentCount) {
                for (let i = currentCount; i < count; i++) {
                    repeaterEl.insertAdjacentHTML('beforeend', templateFn(i));
                }
            } else if (count < currentCount) {
                for (let i = currentCount - 1; i >= count; i--) {
                    rows[i].remove();
                }
            }

            if (counterEl) {
                counterEl.textContent = count + (count === 1 ? ` ${singularLabel}` : ` ${pluralLabel}`);
            }

            if (sectionEl) {
                sectionEl.classList.toggle('hidden', count <= 0);
            }

            return count;
        }

        function bindDobCalculatorsFor(containerEl, rowSelector, dobSelector, ageSelector) {
            containerEl.querySelectorAll(rowSelector).forEach(row => {
                const dob = row.querySelector(dobSelector);
                const age = row.querySelector(ageSelector);
                if (!dob || !age) return;
                const updateAge = () => age.value = ageFromDob(dob.value);
                dob.addEventListener('change', updateAge);
                updateAge();
            });
        }

        // ---------- Above 2 Years ----------
        function above2Template(index, child = {}) {
            return `
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4" data-row>
                <div class="mb-4 flex items-center justify-between">
                    <h4 class="font-semibold text-slate-950">Above 2 Years - Child ${index + 1}</h4>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Name</label>
                        <input type="text" name="above_2_years_children[${index}][name]" value="${escapeHtml(child.name || '')}" class="w-full rounded-lg border border-slate-300 p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Date of Birth</label>
                        <input type="date" name="above_2_years_children[${index}][date_of_birth]" value="${escapeHtml(child.date_of_birth || '')}" class="above2-dob w-full rounded-lg border border-slate-300 p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Age</label>
                        <input type="number" name="above_2_years_children[${index}][age]" value="${escapeHtml(child.age || '')}" class="above2-age w-full rounded-lg border border-slate-300 bg-slate-100 p-3 text-sm" readonly required>
                    </div>
                </div>
            </div>
        `;
        }

        // ---------- Below 2 Years ----------
        function below2Template(index, child = {}) {
            return `
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4" data-row>
                <div class="mb-4 flex items-center justify-between">
                    <h4 class="font-semibold text-slate-950">Below 2 Years - Child ${index + 1}</h4>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Name</label>
                        <input type="text" name="below_2_years_children[${index}][name]" value="${escapeHtml(child.name || '')}" class="w-full rounded-lg border border-slate-300 p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Date of Birth</label>
                        <input type="date" name="below_2_years_children[${index}][date_of_birth]" value="${escapeHtml(child.date_of_birth || '')}" class="below2-dob w-full rounded-lg border border-slate-300 p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Age</label>
                        <input type="number" name="below_2_years_children[${index}][age]" value="${escapeHtml(child.age || '')}" class="below2-age w-full rounded-lg border border-slate-300 bg-slate-100 p-3 text-sm" readonly required>
                    </div>
                </div>
            </div>
        `;
        }

        // ---------- Adults ----------
        function adultTemplate(index, adult = {}) {
            return `
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4" data-row>
                <div class="mb-4 flex items-center justify-between">
                    <h4 class="font-semibold text-slate-950">Adult ${index + 1}</h4>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Name</label>
                        <input type="text" name="adults[${index}][name]" value="${escapeHtml(adult.name || '')}" class="w-full rounded-lg border border-slate-300 p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Date of Birth</label>
                        <input type="date" name="adults[${index}][date_of_birth]" value="${escapeHtml(adult.date_of_birth || '')}" class="adult-dob w-full rounded-lg border border-slate-300 p-3 text-sm" required>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Age</label>
                        <input type="number" name="adults[${index}][age]" value="${escapeHtml(adult.age || '')}" class="adult-age w-full rounded-lg border border-slate-300 bg-slate-100 p-3 text-sm" readonly required>
                    </div>
                </div>
            </div>
        `;
        }

        // ---------- Billing preview ----------
        function updateBillingPreview() {
            const option = packageSelect.options[packageSelect.selectedIndex];
            const sessionPrice = Number(option?.dataset.price || 0);
            const childrenCount = Number(document.getElementById('children_count').value || 0);

            // group specific package selects
            const optionAbv = packageSelect1.options[packageSelect1.selectedIndex];
            const optionBlw = packageSelect2.options[packageSelect2.selectedIndex];
            const optionAdult = packageSelect3.options[packageSelect3.selectedIndex];
            const above2PricePer = Number(optionAbv?.dataset.price || 0);
            const below2PricePer = Number(optionBlw?.dataset.price || 0);
            const adultPricePer = Number(optionAdult?.dataset.price || 0);

            const above2Count = Number(document.getElementById('above_2_years').value || 0);
            const below2Count = Number(document.getElementById('below_2_years').value || 0);
            const adultsCount = Number(document.getElementById('adults_count').value || 0);

            const isSocksOnly = packageSelect.value === 'socks_only';
            // Session is a single selection (not multiplied by children count)
            const mainPackageTotal = isSocksOnly ? 0 : sessionPrice;
            const above2Total = above2PricePer * above2Count;
            const below2Total = below2PricePer * below2Count;
            const adultsTotal = adultPricePer * adultsCount;
            const packageTotal = mainPackageTotal + above2Total + below2Total + adultsTotal;

            const adultSocksPrice = Number(document.getElementById('adult_socks_price').value || 0);
            const adultSocksQty = Number(document.getElementById('adult_socks_qty').value || 0);
            const kidsSocksPrice = Number(document.getElementById('kids_socks_price').value || 0);
            const kidsSocksQty = Number(document.getElementById('kids_socks_qty').value || 0);
            const adultSocksTotal = adultSocksPrice * adultSocksQty;
            const kidsSocksTotal = kidsSocksPrice * kidsSocksQty;
            const socksTotal = adultSocksTotal + kidsSocksTotal;

            const extra1 = Number(document.getElementById('extra_package_price_1').value || 0)
                * Number(document.getElementById('extra_package_qty_1').value || 0);

            const extra2 = Number(document.getElementById('extra_package_price_2').value || 0)
                * Number(document.getElementById('extra_package_qty_2').value || 0);

            const extraPackagesTotal = extra1 + extra2;

            const price = packageTotal + socksTotal + extraPackagesTotal;

            // total before discounts/gst/points (explicit sum of all components)
            const totalBeforeAdjustments = sessionPrice + above2Total + below2Total + adultsTotal + adultSocksTotal + kidsSocksTotal + extraPackagesTotal;

            const duration = option?.dataset.duration || 0;
            const discountPercent = Number(document.getElementById('discount_percent').value || 0);
            const gstPercent = Number(document.getElementById('gst_percentage').value || 6);
            const points = Number(document.getElementById('redeemed_points').value || 0);
            const discountAmount = (price * discountPercent) / 100;
            const amountAfterDiscount = price - discountAmount;
            const gstAmount = (amountAfterDiscount * gstPercent) / 100;
            const pointsAmount = points * 0.10;

            const grandTotal = Math.max(0, amountAfterDiscount + gstAmount - pointsAmount);

            document.getElementById('previewSession').textContent =
                option?.dataset.name ? `${option.dataset.name} (${duration} min)` : '-';
            // show pricing as total before discount/GST/points
            document.getElementById('previewPrice').textContent = money(totalBeforeAdjustments);
            document.getElementById('previewDiscount').textContent = money(discountAmount);
            document.getElementById('previewGST').textContent = money(gstAmount);
            document.getElementById('previewPoints').textContent = money(pointsAmount);
            document.getElementById('previewChildren').textContent = childrenCount;
            // show session price separately (single selection)
            document.getElementById('previewSessionAmount').textContent = money(sessionPrice);

            const above2Name = optionAbv?.dataset.name || '';
            const below2Name = optionBlw?.dataset.name || '';
            const adultsName = optionAdult?.dataset.name || '';

            document.getElementById('previewAbove2').textContent = above2Name ? `${above2Name} — ${money(above2Total)}` : money(above2Total);
            document.getElementById('previewBelow2').textContent = below2Name ? `${below2Name} — ${money(below2Total)}` : money(below2Total);
            document.getElementById('previewAdults').textContent = adultsName ? `${adultsName} — ${money(adultsTotal)}` : money(adultsTotal);
            document.getElementById('previewAdultSocks').textContent = money(adultSocksTotal);
            document.getElementById('previewKidsSocks').textContent = money(kidsSocksTotal);
            document.getElementById('previewTotal').textContent = money(grandTotal);
        }

        function buildSearchableSelect(select) {
            const wrapper = document.createElement('div');
            wrapper.className = 'relative';

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'flex w-full items-center justify-between gap-3 rounded-lg border border-slate-300 bg-white p-3 text-left text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100';
            button.innerHTML = `<span class="truncate"></span><span class="text-slate-400">&darr;</span>`;

            const panel = document.createElement('div');
            panel.className = 'absolute z-30 mt-1 hidden w-full rounded-lg border border-slate-200 bg-white p-2 shadow-lg';

            const search = document.createElement('input');
            search.type = 'search';
            search.placeholder = select.dataset.searchPlaceholder || 'Search';
            search.className = 'mb-2 w-full rounded-lg border border-slate-300 p-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100';

            const list = document.createElement('div');
            list.className = 'max-h-56 overflow-auto';

            const empty = document.createElement('div');
            empty.className = 'hidden px-3 py-2 text-sm text-slate-500';
            empty.textContent = 'No results found';

            function selectedOption() {
                return select.options[select.selectedIndex] || select.options[0];
            }

            function updateButton() {
                button.querySelector('span').textContent = selectedOption()?.textContent.trim() || 'Select';
            }

            function renderOptions() {
                const term = search.value.trim().toLowerCase();
                list.innerHTML = '';
                let count = 0;

                Array.from(select.options).forEach(option => {
                    const haystack = option.dataset.search || option.textContent.toLowerCase();
                    if (term && !haystack.includes(term)) {
                        return;
                    }

                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'block w-full rounded-md px-3 py-2 text-left text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700';
                    item.textContent = option.textContent.trim();
                    item.disabled = option.disabled;
                    item.addEventListener('click', () => {
                        select.value = option.value;
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        panel.classList.add('hidden');
                        search.value = '';
                        renderOptions();
                        updateButton();
                    });
                    list.appendChild(item);
                    count++;
                });

                empty.classList.toggle('hidden', count > 0);
            }

            function openPanel() {
                panel.classList.remove('hidden');
                renderOptions();
                search.focus();
            }

            button.addEventListener('click', () => {
                panel.classList.contains('hidden') ? openPanel() : panel.classList.add('hidden');
            });
            search.addEventListener('input', renderOptions);
            select.addEventListener('change', updateButton);
            document.addEventListener('click', event => {
                if (!wrapper.contains(event.target)) {
                    panel.classList.add('hidden');
                }
            });

            panel.appendChild(search);
            panel.appendChild(list);
            panel.appendChild(empty);
            wrapper.appendChild(button);
            wrapper.appendChild(panel);
            select.insertAdjacentElement('afterend', wrapper);
            updateButton();
        }

        function closeHistoryModal() {
            historyModal.classList.add('hidden');
        }

        function showHistoryModal() {
            historyModal.classList.remove('hidden');
        }

        function hideLookup() {
            customerPoints = 0;
            document.getElementById('redeemed_points').value = 0;
            document.getElementById('billing_notes').value = '';
            updateBillingPreview();
            panel.classList.add('hidden');
            title.textContent = '';
            meta.textContent = '';
            closeHistoryModal();
        }

        viewDetailsBtn.addEventListener('click', showHistoryModal);
        closeHistoryModalBtn.addEventListener('click', closeHistoryModal);
        historyModal.addEventListener('click', function(event) {
            if (event.target === historyModal) {
                closeHistoryModal();
            }
        });

        // ---------- Children count listener ----------
        countInput.addEventListener('input', () => {
            let newCount = parseInt(countInput.value) || 0;
            if (newCount < 0) newCount = 0;
            if (newCount > 20) newCount = 20;
            countInput.value = newCount;

            const currentCount = repeater.querySelectorAll('[data-child-row]').length;

            if (newCount > currentCount) {
                for (let i = currentCount; i < newCount; i++) {
                    repeater.insertAdjacentHTML('beforeend', childTemplate(i, {}));
                }
            } else if (newCount < currentCount) {
                const rows = repeater.querySelectorAll('[data-child-row]');
                for (let i = currentCount - 1; i >= newCount; i--) {
                    rows[i].remove();
                }
            }

            childrenCounter.textContent = newCount + (newCount === 1 ? ' child' : ' children');
            bindDobCalculators();
            updateBillingPreview();
        });

        // ---------- Above 2 years listener ----------
        above2Input.addEventListener('input', () => {
            const count = manageRepeaterRows(
                above2Repeater, above2Counter, above2Section,
                above2Input.value, above2Template, 'child', 'children'
            );
            above2Input.value = count;
            if (above2yearDiv) above2yearDiv.classList.toggle('hidden', count <= 0);
                bindDobCalculatorsFor(above2Repeater, '[data-row]', '.above2-dob', '.above2-age');
                updateBillingPreview();
        });

        // ---------- Below 2 years listener ----------
        below2Input.addEventListener('input', () => {
            const count = manageRepeaterRows(
                below2Repeater, below2Counter, below2Section,
                below2Input.value, below2Template, 'child', 'children'
            );
            below2Input.value = count;
            if (below2yearDiv) below2yearDiv.classList.toggle('hidden', count <= 0);
            bindDobCalculatorsFor(below2Repeater, '[data-row]', '.below2-dob', '.below2-age');
            updateBillingPreview();
        });

        // ---------- Adults listener ----------
        adultsInput.addEventListener('input', () => {
            const count = manageRepeaterRows(
                adultsRepeater, adultsCounter, adultsSection,
                adultsInput.value, adultTemplate, 'adult', 'adults'
            );
            adultsInput.value = count;
            if (adultsDiv) adultsDiv.classList.toggle('hidden', count <= 0);
            bindDobCalculatorsFor(adultsRepeater, '[data-row]', '.adult-dob', '.adult-age');
            updateBillingPreview();
        });

        packageSelect.addEventListener('change', updateBillingPreview);
        packageSelect1.addEventListener('change', updateBillingPreview);
        packageSelect2.addEventListener('change', updateBillingPreview);
        packageSelect3.addEventListener('change', updateBillingPreview);
        discountInput.addEventListener('input', updateBillingPreview);

        document.getElementById('gst_percentage').addEventListener('input', updateBillingPreview);
        document.getElementById('redeemed_points').addEventListener('input', updateBillingPreview);

        document.getElementById('adult_socks_price').addEventListener('input', updateBillingPreview);
        document.getElementById('adult_socks_qty').addEventListener('input', updateBillingPreview);
        document.getElementById('kids_socks_price').addEventListener('input', updateBillingPreview);
        document.getElementById('kids_socks_qty').addEventListener('input', updateBillingPreview);

        buildSearchableSelect(customerPreviewSelect);
        buildSearchableSelect(packageSelect);
        buildSearchableSelect(packageSelect1);
        buildSearchableSelect(packageSelect2);
        buildSearchableSelect(packageSelect3);

        mobileInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
            clearTimeout(lookupTimer);

            if (this.value.length < 10) {
                hideLookup();
                return;
            }

            lookupTimer = setTimeout(function() {
                fetch(`{{ route($isStaff ? 'staff.customer.lookup' : 'customer.lookup') }}?mobile=${encodeURIComponent(mobileInput.value)}`)
                    .then(response => response.json())
                    .then(data => {

                        const existingRemaining = packageSelect.querySelector('option[value="remaining_package"]');
                        if (existingRemaining) {
                            existingRemaining.remove();
                        }

                        if (!data.found) {
                            hideLookup();
                            return;
                        }

                        document.getElementById('name').value = data.customer.name || '';
                        document.getElementById('email').value = data.customer.email || '';
                        document.getElementById('address').value = data.customer.address || '';

                        countInput.value = data.customer.children_count || 0;
                        renderChildren(data.customer.children || []);

                        if (data.customer.can_use_remaining_package) {
                            const option = document.createElement('option');
                            option.value = 'remaining_package';
                            option.dataset.name = 'Remaining Time Package';
                            option.dataset.duration = data.customer.remaining_minutes;
                            option.dataset.price = 0;
                            option.text = `Remaining Time Package (${data.customer.remaining_minutes} min)`;
                            packageSelect.appendChild(option);
                        }

                        title.textContent = 'Returning customer found';
                        document.getElementById('returningCustomerDescription').textContent = 'Existing customer details are available for review.';

                        const historyRows = data.customer.visits && data.customer.visits.length
                            ? data.customer.visits.map(visit => {
                                const childNames = data.customer.children && data.customer.children.length
                                    ? data.customer.children.map(child => child.name).join(', ')
                                    : 'None';
                                const packageInfo = data.customer.last_package_name
                                    ? `${data.customer.last_package_name} (${data.customer.last_package_duration || 'N/A'}m) - ₹${data.customer.last_package_price ?? '0.00'}`
                                    : 'None';
                                const remainingTime = data.customer.remaining_minutes != null
                                    ? `${data.customer.remaining_minutes} min`
                                    : 'N/A';

                                return `
                                    <tr>
                                        <td class="px-4 py-3 text-slate-700">${visit.visited_at}</td>
                                        <td class="px-4 py-3 text-slate-700">${childNames}</td>
                                        <td class="px-4 py-3 text-slate-700">${packageInfo}</td>
                                        <td class="px-4 py-3 text-slate-700">${remainingTime}</td>
                                    </tr>
                                `;
                            }).join('')
                            : `<tr><td class="px-4 py-3 text-slate-700" colspan="4">No visits yet</td></tr>`;

                        historyModalCustomerName.textContent = data.customer.name || '-';
                        historyModalCustomerPhone.textContent = data.customer.contact || '-';
                        historyModalCustomerPackage.textContent = data.customer.last_package_name ? `${data.customer.last_package_name} (${data.customer.last_package_duration}m) - ₹${data.customer.last_package_price}` : 'None';
                        historyModalCustomerChildren.textContent = data.customer.children && data.customer.children.length ? data.customer.children.map(child => child.name).join(', ') : 'None';
                        historyModalCustomerChildrenDetails.innerHTML = data.customer.children && data.customer.children.length
                            ? data.customer.children.map(child => {
                                const packageInfo = child.package_name ? `${child.package_name} (${child.package_duration || 'N/A'}m) - ₹${child.package_price ?? '0.00'}` : 'None';
                                return `
                                    <tr>
                                        <td class="px-4 py-3 text-slate-700">${child.name}</td>
                                        <td class="px-4 py-3 text-slate-700">${child.date_of_birth || 'N/A'}</td>
                                        <td class="px-4 py-3 text-slate-700">${child.age ?? 'N/A'}</td>
                                        <td class="px-4 py-3 text-slate-700">${packageInfo}</td>
                                    </tr>
                                `;
                            }).join('')
                            : `
                                <tr>
                                    <td class="px-4 py-3 text-slate-700" colspan="4">No child details available</td>
                                </tr>
                              `;
                        historyModalCustomerVisitsCount.textContent = data.customer.visits_count || 0;
                        historyModalCustomerVisits.innerHTML = historyRows;

                        customerPoints = parseInt(data.customer.loyalty_points || 0);
                        const redeemInput = document.getElementById('redeemed_points');
                        redeemInput.max = customerPoints;
                        redeemInput.placeholder = customerPoints > 0 ?
                            `Available: ${customerPoints} points` :
                            'No loyalty points available';
                        redeemInput.value = '';

                        updateBillingPreview();

                        meta.innerHTML = `
                            <div>${data.customer.visits_count || 0} visit(s)</div>
                            <div>${data.customer.credit_minutes || 0} carry-forward minute(s)</div>
                            <div>${data.customer.remaining_minutes || 0} remaining package minute(s)</div>
                            <div>${customerPoints} loyalty point(s)</div>

                            <div class="mt-2"><strong>Total Visits: </strong> ${data.customer.visits_count || 0}</div>
                            <div>Last Visit: <strong>${data.customer.last_visit || 'First Visit'}</strong></div>

                            ${data.customer.last_package_name ? `
                                <hr class="my-2">
                                <div><strong>Last Plan:</strong> ${data.customer.last_package_name}</div>
                                <div><strong>Duration:</strong> ${data.customer.last_package_duration} mins</div>
                                <div><strong>Price:</strong> ₹${data.customer.last_package_price}</div>
                            ` : ''}
                        `;

                        viewDetailsBtn.classList.remove('hidden');
                        panel.classList.remove('hidden');
                    })
                    .catch(hideLookup);
            }, 300);
        });

        document.getElementById('redeemed_points').addEventListener('input', function() {
            if (customerPoints <= 0) {
                updateBillingPreview();
                return;
            }
            let enteredPoints = parseInt(this.value || 0);
            if (enteredPoints > customerPoints) {
                alert('Only ' + customerPoints + ' loyalty points available.');
                this.value = customerPoints;
            }
            updateBillingPreview();
        });

        ['extra_package_price_1', 'extra_package_qty_1', 'extra_package_price_2', 'extra_package_qty_2'].forEach(id => {
            document.getElementById(id).addEventListener('input', updateBillingPreview);
        });

        // ---------- Initial render (repopulate old() values on validation errors) ----------
        renderChildren(oldChildren);

        manageRepeaterRows(above2Repeater, above2Counter, above2Section, above2Input.value, above2Template, 'child', 'children');
        if (oldAbove2.length) {
            above2Repeater.innerHTML = '';
            oldAbove2.forEach((child, i) => above2Repeater.insertAdjacentHTML('beforeend', above2Template(i, child)));
        }
        bindDobCalculatorsFor(above2Repeater, '[data-row]', '.above2-dob', '.above2-age');
        if (above2yearDiv) above2yearDiv.classList.toggle('hidden', Number(above2Input.value || 0) <= 0);

        manageRepeaterRows(below2Repeater, below2Counter, below2Section, below2Input.value, below2Template, 'child', 'children');
        if (oldBelow2.length) {
            below2Repeater.innerHTML = '';
            oldBelow2.forEach((child, i) => below2Repeater.insertAdjacentHTML('beforeend', below2Template(i, child)));
        }
        bindDobCalculatorsFor(below2Repeater, '[data-row]', '.below2-dob', '.below2-age');
        if (below2yearDiv) below2yearDiv.classList.toggle('hidden', Number(below2Input.value || 0) <= 0);

        manageRepeaterRows(adultsRepeater, adultsCounter, adultsSection, adultsInput.value, adultTemplate, 'adult', 'adults');
        if (oldAdults.length) {
            adultsRepeater.innerHTML = '';
            oldAdults.forEach((adult, i) => adultsRepeater.insertAdjacentHTML('beforeend', adultTemplate(i, adult)));
        }
        bindDobCalculatorsFor(adultsRepeater, '[data-row]', '.adult-dob', '.adult-age');
        if (adultsDiv) adultsDiv.classList.toggle('hidden', Number(adultsInput.value || 0) <= 0);

        updateBillingPreview();
    });
</script>
@endpush
