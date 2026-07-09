@extends('layouts.app')
@section('title', 'QR Scanner')

@section('content')
<div class="min-h-screen bg-slate-950 py-10">
    <div class="container">
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-black text-white">🎮 Roar & Rumble</h1>
            <p class="mt-2 text-lg text-slate-400">Customer Check-In / Check-Out Scanner</p>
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
                    {{-- Camera permission error message --}}
                    <div id="cameraError" class="mb-4 hidden rounded-xl bg-red-600 p-4 text-white text-sm"></div>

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
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let html5QrCode = null;
    let isProcessing = false;

    function renderResult(type, customer, message, remaining = null) {
        const bgColor = type === 'CHECK-IN'
            ? 'from-emerald-500 to-green-600'
            : 'from-orange-500 to-red-600';

        document.getElementById('scanResult').innerHTML = `
            <div class="rounded-3xl bg-gradient-to-r ${bgColor} p-6 shadow-2xl">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-black text-white">${type}</h2>
                        <p class="mt-2 text-lg text-white/90">${message}</p>
                        <div class="mt-4 space-y-1 text-white">
                            <p>👤 Customer: <strong>${customer}</strong></p>
                            ${remaining ? `<p>⏳ Remaining: <strong>${remaining} mins</strong></p>` : ''}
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
        if (isProcessing) return;
        isProcessing = true;

        html5QrCode.stop().catch(() => {});

        fetch("{{ route('session.scan.qr') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ token: decodedText })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: data.type || 'Session Updated',
                    text: data.message,
                    timer: 2200,
                    showConfirmButton: false
                });
                renderResult(data.type, data.customer, data.message, data.remaining_minutes);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Scan Failed',
                    text: data.message
                });
                document.getElementById('scanResult').innerHTML = `
                    <div class="rounded-3xl bg-red-600 p-6 text-white shadow-2xl">
                        ❌ ${data.message}
                    </div>
                `;
            }
            // Restart scanner after 3 seconds
            setTimeout(() => {
                isProcessing = false;
                startScanner();
            }, 3000);
        })
        .catch(err => {
            console.error(err);
            isProcessing = false;
            startScanner();
        });
    }

    function startScanner() {
        document.getElementById('reader').innerHTML = '';

        html5QrCode = new Html5Qrcode("reader");

        const boxSize = Math.min(
            250,
            document.getElementById('reader').clientWidth - 40
        );

        const config = {
            fps: 10,
            qrbox: { width: boxSize, height: boxSize },
            facingMode: "environment",
            experimentalFeatures: {
                useBarCodeDetectorIfSupported: true
            }
        };

        html5QrCode.start(
            { facingMode: "environment" },
            config,
            onScanSuccess
        ).catch(err => {
            const msg = String(err);
            let friendly = "Camera access denied. Please allow camera permission and reload.";

            if (msg.includes("NotFoundError") || msg.includes("DevicesNotFoundError")) {
                friendly = "No camera found on this device.";
            } else if (msg.includes("NotAllowedError") || msg.includes("PermissionDeniedError")) {
                friendly = "Camera permission denied. Please allow camera access in your browser settings and reload.";
            } else if (msg.includes("https") || msg.includes("secure")) {
                friendly = "Camera requires HTTPS. Please access this page over a secure (HTTPS) connection.";
            }

            const errEl = document.getElementById('cameraError');
            errEl.textContent = friendly;
            errEl.classList.remove('hidden');
        });
    }

    document.addEventListener('DOMContentLoaded', startScanner);
</script>
@endpush