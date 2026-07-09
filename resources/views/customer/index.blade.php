@extends(auth('staff')->check() ? 'layouts.staff' : 'layouts.app')

@section('title', 'Customer Masters')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Customer Management</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Customers</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Use mobile number as the primary ID, auto-fetch returning families, and keep visit, credit, and loyalty balances visible.</p>
        </div>
        <a href="{{ auth('staff')->check() ? route('staff.customer.create') : route('customer.create') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
            Add Customer & Billing
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Customers</p>
            <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['total_customers'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Children</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ $stats['total_children'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Returning Customers</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['returning'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Carry Forward</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['credit_minutes'] }}m</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Loyalty Balance</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['loyalty_points'] }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error') || $errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-800">{{ session('error') ?? $errors->first() }}</div>
    @endif

    <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-950">Children Table</h3>
                <p class="text-sm text-slate-500">Every child is stored as an individual record with customer relation, DOB, age, and QR reference.</p>
            </div>
            <input id="childSearch" type="search" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100 lg:w-72" placeholder="Search child or customer">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">S.No</th>
                        <th class="px-4 py-3 text-left">Child ID</th>
                        <th class="px-4 py-3 text-left">Child Name</th>
                        <th class="px-4 py-3 text-left">Date of Birth</th>
                        <th class="px-4 py-3 text-left">Age</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Phone</th>
                        <th class="px-4 py-3 text-left">QR Code</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($children as $child)
                        <tr class="child-row hover:bg-slate-50" data-search="{{ strtolower($child->name.' '.$child->customer?->name.' '.$child->customer?->contact) }}">
                            <td class="px-4 py-4 font-semibold text-slate-950">{{ $loop->iteration }}</td>
                            <td class="px-4 py-4 text-slate-600">#{{ $child->id }}</td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $child->name }}</div>
                                <div class="text-xs text-slate-500">Customer ID: {{ $child->customer_id }}</div>
                            </td>
                            <td class="px-4 py-4">{{ optional($child->date_of_birth)->format('d M Y') ?: '-' }}</td>
                            <td class="px-4 py-4">{{ $child->age !== null ? $child->age.' years' : '-' }}</td>
                            <td class="px-4 py-4">
                                <div class="font-medium text-slate-800">{{ $child->customer->name ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $child->customer->email ?? '' }}</div>
                            </td>
                            <td class="px-4 py-4">{{ $child->customer->contact ?? '-' }}</td>
                            <td class="px-4 py-4">
                                @if($child->qr_code_path)
                                    <button type="button" class="view-qr-btn rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50"
                                        data-customer="{{ $child->name }}"
                                        data-mobile="{{ $child->customer->contact ?? '' }}"
                                        data-qr="{{ asset('storage/' . $child->qr_code_path) }}"
                                        data-download="{{ asset('storage/' . $child->qr_code_path) }}"
                                        data-file="child-qr-{{ $child->id }}.svg">
                                        QR Code
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">No QR</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-slate-500">No child records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-950">Customer Directory</h3>
                <p class="text-sm text-slate-500">Name, mobile ID, child details, visit history, credits, and points.</p>
            </div>
            <input id="customerSearch" type="search" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100 lg:w-72" placeholder="Search by name or mobile">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">S.No</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Child</th>
                        <th class="px-4 py-3 text-left">Visits</th>
                        <th class="px-4 py-3 text-left">Credit</th>
                        <th class="px-4 py-3 text-left">Points</th>
                        <th class="px-4 py-3 text-left">Created By</th>
                        <th class="px-4 py-3 text-left">QR Code</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="customerRows" class="divide-y divide-slate-200">
                    @forelse ($customers as $customer)
                        @php
                            $visitRows = $customer->visits->map(fn ($visit) => [
                                'visited_at' => optional($visit->visited_at)->format('d M Y, h:i A'),
                                'checked_out_at' => optional($visit->checked_out_at)->format('d M Y, h:i A'),
                                'notes' => $visit->notes,
                            ])->values();
                        @endphp
                        <tr class="customer-row hover:bg-slate-50" data-search="{{ strtolower($customer->name.' '.$customer->contact.' '.$customer->child_name.' '.$customer->children->pluck('name')->implode(' ')) }}">
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $loop->iteration }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $customer->name }}</div>
                                <div class="text-xs text-slate-500">{{ $customer->contact }}</div>
                            </td>
                            <td class="px-4 py-4">
                                @if($customer->children->isNotEmpty())
                                    <div class="space-y-1">
                                        @foreach($customer->children as $child)
                                            <div>
                                                <div class="font-medium text-slate-800">{{ $child->name }}</div>
                                                <div class="text-xs text-slate-500">{{ $child->age !== null ? $child->age.' years' : 'Age not set' }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="font-medium text-slate-800">{{ $customer->child_name ?: '-' }}</div>
                                    <div class="text-xs text-slate-500">{{ $customer->age !== null ? $customer->age.' years' : 'Age not set' }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <button type="button" class="visit-history-btn rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                                    data-customer="{{ $customer->name }}"
                                    data-visits-id="customer-visits-{{ $customer->id }}">
                                    {{ $customer->visits->count() }} visit(s)
                                </button>
                                <script type="application/json" id="customer-visits-{{ $customer->id }}">@json($visitRows)</script>
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">{{ floor(($customer->credit_seconds ?? 0) / 60) }} min</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ $customer->loyalty_points ?? 0 }} pts</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-medium text-slate-800">{{ $customer->creator->name ?? 'Admin' }}</div>
                                <div class="text-xs text-slate-500">{{ optional($customer->created_at)->format('d M Y, h:i A') }}</div>
                            </td>
                            <td class="px-4 py-4 text-center">
                                @if($customer->children->whereNotNull('qr_code_path')->isNotEmpty())
                                    <div class="flex flex-col gap-2">
                                        @foreach($customer->children->whereNotNull('qr_code_path') as $child)
                                            <button type="button" class="view-qr-btn rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50"
                                                data-customer="{{ $child->name }}"
                                                data-mobile="{{ $customer->contact }}"
                                                data-qr="{{ asset('storage/' . $child->qr_code_path) }}"
                                                data-download="{{ asset('storage/' . $child->qr_code_path) }}"
                                                data-file="child-qr-{{ $child->id }}.svg">
                                                {{ $child->name }} QR
                                            </button>
                                        @endforeach
                                    </div>
                                @elseif($customer->qr_code_path)
                                    <button type="button" class="view-qr-btn mr-2 rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50"
                                        data-customer="{{ $customer->name }}"
                                        data-mobile="{{ $customer->contact }}"
                                        data-qr="{{ asset('storage/' . $customer->qr_code_path) }}"
                                        data-download="{{ asset('storage/' . $customer->qr_code_path) }}"
                                        data-file="customer-qr-{{ $customer->id }}.svg">
                                        QR Code
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">
                                        No QR
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if(!auth('staff')->check())
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" class="edit-btn rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                                            data-id="{{ $customer->id }}"
                                            data-name="{{ $customer->name }}"
                                            data-contact="{{ $customer->contact }}"
                                            data-child-name="{{ $customer->child_name }}"
                                            data-age="{{ $customer->age }}">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('customer.destroy', $customer->id) }}" data-confirm-title="Delete this customer?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-10 text-center text-slate-500">No customers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="editCustomerModal" class="fixed inset-0 z-[9999] hidden bg-slate-950/60 p-4">
    <div class="flex min-h-full items-center justify-center">
        <div class="w-full max-w-2xl rounded-lg bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-950">Edit Customer</h3>
                    <p class="text-sm text-slate-500">Update master details for this mobile ID.</p>
                </div>
                <button type="button" id="closeCustomerModal" class="rounded-lg px-3 py-2 text-slate-500 hover:bg-slate-100">Close</button>
            </div>
            <form method="POST" id="editCustomerForm" class="p-5">
                @csrf
                @method('PUT')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit_contact" class="mb-1 block text-sm font-medium text-slate-700">Mobile Number</label>
                        <input type="text" inputmode="numeric" name="contact" id="edit_contact" class="w-full rounded-lg border border-slate-300 p-3" required>
                    </div>
                    <div>
                        <label for="edit_name" class="mb-1 block text-sm font-medium text-slate-700">Name</label>
                        <input type="text" name="name" id="edit_name" class="w-full rounded-lg border border-slate-300 p-3" required>
                    </div>
                    <div>
                        <label for="edit_child_name" class="mb-1 block text-sm font-medium text-slate-700">Child Name</label>
                        <input type="text" name="child_name" id="edit_child_name" class="w-full rounded-lg border border-slate-300 p-3" required>
                    </div>
                    <div>
                        <label for="edit_age" class="mb-1 block text-sm font-medium text-slate-700">Child Age</label>
                        <input type="number" min="0" max="120" name="age" id="edit_age" class="w-full rounded-lg border border-slate-300 p-3">
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" id="cancelCustomerModal" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Update Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="visitHistoryModal" class="fixed inset-0 z-[9999] hidden bg-slate-950/60 p-4">
    <div class="flex min-h-full items-center justify-center">
        <div class="w-full max-w-3xl rounded-lg bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 id="visitHistoryCustomer" class="text-lg font-semibold text-slate-950"></h3>
                    <p class="text-sm text-slate-500">Visit history for this customer.</p>
                </div>
                <button type="button" id="closeVisitHistoryModal" class="rounded-lg px-3 py-2 text-slate-500 hover:bg-slate-100">Close</button>
            </div>
            <div class="max-h-[70vh] overflow-y-auto p-5">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="p-3 text-left">#</th>
                            <th class="p-3 text-left">Check In</th>
                            <th class="p-3 text-left">Check Out</th>
                            <th class="p-3 text-left">Notes</th>
                        </tr>
                    </thead>
                    <tbody id="visitHistoryTable" class="divide-y divide-slate-200"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="qrModal" class="fixed inset-0 z-[9999] hidden bg-slate-950/60 p-4">
    <div class="flex min-h-full items-center justify-center">
        <div class="w-full max-w-md rounded-lg bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 id="qrCustomerName" class="text-lg font-semibold text-slate-950">
                        Customer QR
                    </h3>
                    <p class="text-sm text-slate-500">
                        Scan for check-in / checkout
                    </p>
                </div>

                <button type="button" id="closeQrModal" class="rounded-lg px-3 py-2 text-slate-500 hover:bg-slate-100">
                    Close
                </button>
            </div>

            <div class="p-6">
                <div class="flex flex-col items-center gap-4">
                    <img id="qrImage" src="" alt="QR Code" class="h-64 w-64 rounded border border-slate-200 bg-white p-2">

                    <a id="downloadQrBtn" href="" download="" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                        Download QR
                    </a>

                    <!-- <a id="shareWhatsappBtn" href="#" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
                        WhatsApp
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('editCustomerModal');
    const form = document.getElementById('editCustomerForm');
    const search = document.getElementById('customerSearch');
    const childSearch = document.getElementById('childSearch');

    function closeModal() {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    document.querySelectorAll('.edit-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('edit_name').value = this.dataset.name || '';
            document.getElementById('edit_contact').value = this.dataset.contact || '';
            document.getElementById('edit_child_name').value = this.dataset.childName || '';
            document.getElementById('edit_age').value = this.dataset.age || '';
            form.action = `/customer/${this.dataset.id}`;
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
    });

    document.getElementById('edit_contact').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '');
    });

    document.getElementById('closeCustomerModal').addEventListener('click', closeModal);
    document.getElementById('cancelCustomerModal').addEventListener('click', closeModal);
    modal.addEventListener('click', event => event.target === modal && closeModal());

    search?.addEventListener('input', function () {
        const term = this.value.trim().toLowerCase();
        document.querySelectorAll('.customer-row').forEach(row => {
            row.classList.toggle('hidden', term && !row.dataset.search.includes(term));
        });
    });

    childSearch?.addEventListener('input', function () {
        const term = this.value.trim().toLowerCase();
        document.querySelectorAll('.child-row').forEach(row => {
            row.classList.toggle('hidden', term && !row.dataset.search.includes(term));
        });
    });

    const visitModal = document.getElementById('visitHistoryModal');
    const visitTable = document.getElementById('visitHistoryTable');
    const visitCustomer = document.getElementById('visitHistoryCustomer');

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[char]));
    }

    document.querySelectorAll('.visit-history-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            const visits = JSON.parse(document.getElementById(this.dataset.visitsId).textContent || '[]');
            visitCustomer.textContent = this.dataset.customer || 'Visit History';
            visitTable.innerHTML = visits.length
                ? visits.map((visit, index) => `<tr><td class="p-3">${index + 1}</td><td class="p-3">${escapeHtml(visit.visited_at || '-')}</td><td class="p-3">${escapeHtml(visit.checked_out_at || '-')}</td><td class="p-3">${escapeHtml(visit.notes || '-')}</td></tr>`).join('')
                : '<tr><td colspan="4" class="p-6 text-center text-slate-500">No visits recorded.</td></tr>';
            visitModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
    });

    function closeVisitModal() {
        visitModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    document.getElementById('closeVisitHistoryModal').addEventListener('click', closeVisitModal);
    visitModal.addEventListener('click', event => event.target === visitModal && closeVisitModal());
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeModal();
            closeVisitModal();
        }
    });

    const qrModal = document.getElementById('qrModal');
    const qrImage = document.getElementById('qrImage');
    const qrCustomerName = document.getElementById('qrCustomerName');
    const downloadQrBtn = document.getElementById('downloadQrBtn');
    const shareWhatsappBtn = document.getElementById('shareWhatsappBtn');

    // OPEN QR MODAL
    document.querySelectorAll('.view-qr-btn').forEach(function(button){
        button.addEventListener('click', function(){
            qrCustomerName.textContent = this.dataset.customer + ' QR Code';
            qrImage.src = this.dataset.qr;
            downloadQrBtn.href = this.dataset.download;
            downloadQrBtn.download = this.dataset.file;
            qrModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            const customerName = this.dataset.customer;
            const mobile = this.dataset.mobile;
            const qrUrl = this.dataset.qr;
            const message = `Welcome to Roar & Rumble!
                Hi ${customerName}, Your gameplay session QR Code is ready.
                📌 Please use this QR for:
                ✅ Customer Check-In
                ✅ Customer Check-Out

                ⚠️ This QR is valid only for one session.

                📲 QR Code:
                ${qrUrl}

                Thank you for visiting Roar & Rumble!`;

            shareWhatsappBtn.href = `https://wa.me/91${mobile}?text=${encodeURIComponent(message)}`;
        });
    });

    // CLOSE QR MODAL
    function closeQrModal(){
        qrModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    document.getElementById('closeQrModal').addEventListener('click', closeQrModal);
    qrModal.addEventListener('click', event => {
        if(event.target === qrModal){
            closeQrModal();
        }
    });
});
</script>
@endpush
