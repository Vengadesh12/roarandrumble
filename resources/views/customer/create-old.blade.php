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
                        <label for="children_count" class="mb-1 block text-sm font-medium text-slate-700">Number of
                            Children</label>
                        <input type="number" min="1" max="20" name="children_count" id="children_count"
                            value="{{ old('children_count', 1) }}"
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            required>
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
                        class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">1 child</span>
                </div>

                <div id="childrenRepeater" class="space-y-4 p-5"></div>
            </div>
        </section>

        <aside class="space-y-6">
            <div id="returningCustomerPanel"
                class="hidden rounded-lg border border-blue-200 bg-blue-50 p-5 text-sm text-blue-800">
                <div class="font-semibold" id="returningCustomerTitle"></div>
                <div class="mt-2" id="returningCustomerMeta"></div>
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
                                {{ $customer->name }} - {{ $customer->contact }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="package_id" class="mb-1 block text-sm font-medium text-slate-700">Play
                            Session</label>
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
                        </select>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="discount_percent" class="mb-1 block text-sm font-medium text-slate-700">Discount
                                (%)</label>
                            <input id="discount_percent" name="discount_percent" type="number" min="0" max="100"
                                step="0.01" value="{{ old('discount_percent', 0) }}"
                                class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Payment Method</label>
                            <select name="payment_mode" id="payment_mode"
                                class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                required>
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

                            <input type="number" id="gst_percentage" name="gst_percentage" value="6" step="0.01"
                                class="w-full rounded-lg border border-slate-300 p-3">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">
                                Redeem Points
                            </label>

                            <input type="number" id="redeemed_points" name="redeemed_points" value="0" min="0"
                                class="w-full rounded-lg border border-slate-300 p-3">
                        </div>

                    </div>

                    <div>
                        <label for="billing_notes" class="mb-1 block text-sm font-medium text-slate-700">Notes</label>
                        <textarea id="billing_notes" name="billing_notes" rows="3"
                            class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('billing_notes') }}</textarea>
                    </div>

                    <div class="grid gap-3 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm">
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Session</span><span
                                id="previewSession" class="font-semibold text-slate-900">-</span></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Pricing</span><span
                                id="previewPrice" class="font-semibold text-slate-900">Rs. 0.00</span></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Discount</span><span
                                id="previewDiscount" class="font-semibold text-amber-700">Rs. 0.00</span></div>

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
    document.addEventListener('DOMContentLoaded', function () {
        const oldChildren = @json(old('children', []));
        const mobileInput = document.getElementById('contact');
        const countInput = document.getElementById('children_count');
        const repeater = document.getElementById('childrenRepeater');
        const childrenCounter = document.getElementById('childrenCounter');
        const packageSelect = document.getElementById('package_id');
        const discountInput = document.getElementById('discount_percent');
        const customerPreviewSelect = document.getElementById('billing_customer_preview');
        const panel = document.getElementById('returningCustomerPanel');
        const title = document.getElementById('returningCustomerTitle');
        const meta = document.getElementById('returningCustomerMeta');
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

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            }[char]));
        }

        function renderChildren(children = oldChildren) {
            const count = Math.max(1, Math.min(20, Number(countInput.value || 1)));
            countInput.value = count;
            repeater.innerHTML = Array.from({ length: count }, (_, index) => childTemplate(index, children[index] || {})).join('');
            childrenCounter.textContent = count + (count === 1 ? ' child' : ' children');
            bindDobCalculators();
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

        // function updateBillingPreview() {
        //     const option = packageSelect.options[packageSelect.selectedIndex];
        //     const price = Number(option?.dataset.price || 0);
        //     const duration = option?.dataset.duration || 0;
        //     const discountPercent = Number(discountInput.value || 0);
        //     const discount = price * (discountPercent / 100);
        //     const total = Math.max(0, price - discount);

        //     document.getElementById('previewSession').textContent = option?.dataset.name ? `${option.dataset.name} (${duration} min)` : '-';
        //     document.getElementById('previewPrice').textContent = money(price);
        //     document.getElementById('previewDiscount').textContent = money(discount);
        //     document.getElementById('previewTotal').textContent = money(total);
        // }

        function updateBillingPreview() {

            const option = packageSelect.options[packageSelect.selectedIndex];

            const price = Number(option?.dataset.price || 0);

            const duration = option?.dataset.duration || 0;

            const discountPercent =
                Number(document.getElementById('discount_percent').value || 0);

            const gstPercent =
                Number(document.getElementById('gst_percentage').value || 6);

            const points =
                Number(document.getElementById('redeemed_points').value || 0);

            const discountAmount =
                (price * discountPercent) / 100;

            const amountAfterDiscount =
                price - discountAmount;

            const gstAmount =
                (amountAfterDiscount * gstPercent) / 100;

            const pointsAmount =
                points * 0.10;

            const grandTotal =
                Math.max(
                    0,
                    amountAfterDiscount + gstAmount - pointsAmount
                );

            document.getElementById('previewSession').textContent =
                option?.dataset.name
                    ? `${option.dataset.name} (${duration} min)`
                    : '-';

            document.getElementById('previewPrice').textContent =
                money(price);

            document.getElementById('previewDiscount').textContent =
                money(discountAmount);

            document.getElementById('previewGST').textContent =
                money(gstAmount);

            document.getElementById('previewPoints').textContent =
                money(pointsAmount);

            document.getElementById('previewTotal').textContent =
                money(grandTotal);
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

        // function hideLookup() {
        //     panel.classList.add('hidden');
        //     title.textContent = '';
        //     meta.textContent = '';
        // }

        function hideLookup() {
            customerPoints = 0;
            document.getElementById('redeemed_points').value = 0;
            document.getElementById('billing_notes').value = '';

            updateBillingPreview();

            panel.classList.add('hidden');
            title.textContent = '';
            meta.textContent = '';
        }

        countInput.addEventListener('input', () => renderChildren([]));
        packageSelect.addEventListener('change', updateBillingPreview);
        discountInput.addEventListener('input', updateBillingPreview);

        document.getElementById('gst_percentage').addEventListener('input', updateBillingPreview);

        document.getElementById('redeemed_points').addEventListener('input', updateBillingPreview);

        buildSearchableSelect(customerPreviewSelect);
        buildSearchableSelect(packageSelect);

        mobileInput.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '');
            clearTimeout(lookupTimer);

            if (this.value.length < 10) {
                hideLookup();
                return;
            }

            lookupTimer = setTimeout(function () {
                fetch(`{{ route($isStaff ? 'staff.customer.lookup' : 'customer.lookup') }}?mobile=${encodeURIComponent(mobileInput.value)}`)
                    .then(response => response.json())
                    .then(data => {

                        const existingRemaining =
packageSelect.querySelector(
'option[value="remaining_package"]'
);

if(existingRemaining){
    existingRemaining.remove();
}

                        if (!data.found) {
                            hideLookup();
                            return;
                        }

                        document.getElementById('name').value = data.customer.name || '';
                        document.getElementById('email').value = data.customer.email || '';
                        document.getElementById('address').value = data.customer.address || '';

                        document.getElementById('billing_notes').value = data.customer.latest_notes || '';

                        countInput.value = data.customer.children_count || 1;
                        renderChildren(data.customer.children || []);

                        // if(data.customer.remaining_minutes > 0){
                        //     const option =
                        //         document.createElement('option');

                        //     option.value =
                        //         'remaining_package';

                        //     option.dataset.name =
                        //         'Remaining Time Package';

                        //     option.dataset.duration =
                        //         data.customer.remaining_minutes;

                        //     option.dataset.price = 0;

                        //     option.text =
                        //         `Remaining Time Package (${data.customer.remaining_minutes} min)`;

                        //     packageSelect.appendChild(option);
                        // }
                        
                        if(data.customer.remaining_minutes > 0){

                            const option = document.createElement('option');

                            option.value = 'remaining_package';
                            option.dataset.name = 'Remaining Time Package';
                            option.dataset.duration = data.customer.remaining_minutes;
                            option.dataset.price = 0;

                            option.text =
                                `Remaining Time Package (${data.customer.remaining_minutes} min)`;

                            packageSelect.appendChild(option);
                        }

                        title.textContent = 'Returning customer found';
                        // meta.textContent = `${data.customer.visits_count || 0} visit(s), ${data.customer.credit_minutes || 0} carry-forward minute(s), ${data.customer.loyalty_points || 0} loyalty point(s).`;

                        customerPoints = parseInt(data.customer.loyalty_points || 0);

                        const redeemInput = document.getElementById('redeemed_points');

                        redeemInput.max = customerPoints;

                        // Show available points as placeholder only
                        redeemInput.placeholder =
                            customerPoints > 0
                                ? `Available: ${customerPoints} points`
                                : 'No loyalty points available';

                        redeemInput.value = '';

                        // Recalculate bill
                        updateBillingPreview();

                        // meta.textContent = `${data.customer.visits_count || 0} visit(s), ${data.customer.credit_minutes || 0} carry-forward minute(s), ${customerPoints} loyalty point(s).`;
meta.textContent = `${data.customer.visits_count || 0} visit(s),
${data.customer.credit_minutes || 0} carry-forward minute(s),
${data.customer.remaining_minutes || 0} remaining package minute(s),
${customerPoints} loyalty point(s).`;

                        panel.classList.remove('hidden');
                    })
                    .catch(hideLookup);
            }, 300);
        });

        document.getElementById('redeemed_points')
            .addEventListener('input', function () {

                // Skip validation for new customers
                if (customerPoints <= 0) {
                    updateBillingPreview();
                    return;
                }

                let enteredPoints = parseInt(this.value || 0);

                if (enteredPoints > customerPoints) {

                    alert(
                        'Only ' +
                        customerPoints +
                        ' loyalty points available.'
                    );

                    this.value = customerPoints;
                }

                updateBillingPreview();
            });

        document
            .getElementById('gst_percentage')
            .addEventListener('input', updateBillingPreview);

        document
            .getElementById('redeemed_points')
            .addEventListener('input', updateBillingPreview);

        renderChildren();
        updateBillingPreview();
    });
</script>
@endpush
