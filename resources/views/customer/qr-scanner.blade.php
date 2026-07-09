@extends('layouts.app')
@section('title', 'QR Scanner')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="container">
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-black text-white">
                🎮 Roar & Rumble
            </h1>
            <p class="mt-2 text-lg text-slate-400">
                Customer Check-In / Check-Out Scanner
            </p>
        </div>

        <div class="mx-auto max-w-3xl">
            <div class="overflow-hidden rounded-3xl border border-cyan-500/30 bg-slate-900 shadow-2xl shadow-cyan-500/20">
                <div class="border-b border-slate-800 bg-gradient-to-r from-cyan-600 to-blue-700 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-white">QR Scanner</h2>
                            <p class="text-cyan-100">Scan customer gameplay QR</p>
                        </div>

                        <div class="rounded-2xl bg-white/10 p-4">
                            <i class='bx bx-qr-scan text-5xl text-white'></i>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="rounded-3xl border border-slate-700 bg-black p-4">
                        <div id="reader" class="overflow-hidden rounded-2xl"></div>
                    </div>
                    <div id="scanResult" class="mt-6"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    function renderResult(type, customer, message, remaining = null) {
        let bgColor =
            type === 'CHECK-IN'
            ? 'from-emerald-500 to-green-600'
            : 'from-orange-500 to-red-600';

        document.getElementById('scanResult')
            .innerHTML = `
            <div class="rounded-3xl bg-gradient-to-r ${bgColor} p-6 shadow-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-black text-white">${type}</h2>
                        <p class="mt-2 text-lg text-white/90">${message}</p>
                        <div class="mt-4 space-y-1 text-white">
                            <p>👤 Customer: <strong>${customer}</strong> </p>
                            ${ remaining ? `
                                <p>
                                    ⏳ Remaining:
                                    <strong>${remaining} mins</strong>
                                </p>
                                `
                                : ''
                            }
                        </div>
                    </div>
                    <div>
                        <i class='bx bx-check-circle text-7xl text-white'></i>
                    </div>
                </div>
            </div>
        `;
    }

    function onScanSuccess(decodedText) {
        html5QrcodeScanner.clear();
        fetch("{{ route('scan.qr.customer') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },

            body: JSON.stringify({token: decodedText})
        })

        .then(response => response.json())
        .then(data => {
            if(data.success){
                Swal.fire({
                    icon: 'success',
                    title: data.type || 'Customer Updated',
                    text: data.message,
                    timer: 2200,
                    showConfirmButton: false
                });
                renderResult(
                    data.type,
                    data.customer,
                    data.message,
                    data.remaining_minutes
                );
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Scan Failed',
                    text: data.message
                });
                document.getElementById('scanResult')
                    .innerHTML = `
                        <div class="rounded-3xl bg-red-600 p-6 text-white shadow-2xl">
                            ❌ ${data.message}
                        </div>
                    `;
            }
            setTimeout(() => { startScanner(); }, 3000);
        });
    }

    // function startScanner() {
    //     window.html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 280 });
    //     html5QrcodeScanner.render(onScanSuccess);
    // }
    
    function startScanner() {

    const config = {
        fps: 10,
        qrbox: { width: 250, height: 250 },
        rememberLastUsedCamera: true,
        supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
    };

    window.html5QrcodeScanner =
        new Html5QrcodeScanner(
            "reader",
            config,
            false
        );

    html5QrcodeScanner.render(
        onScanSuccess,
        function(error) {
            console.log(error);
        }
    );
}

navigator.mediaDevices
    .getUserMedia({ video: true })
    .then(() => {
        startScanner();
    })
    .catch(err => {

        Swal.fire({
            icon: 'error',
            title: 'Camera Permission Required',
            text: err.message
        });

        console.error(err);
    });

    startScanner();

</script>
@endpush
