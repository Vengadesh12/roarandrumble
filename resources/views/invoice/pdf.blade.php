<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_no }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 0;
            padding: 28px;
        }

        .header {
            background: #0f172a;
            color: #ffffff;
            padding: 24px;
        }

        .eyebrow {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #bae6fd;
            margin-bottom: 10px;
        }

        .company {
            font-size: 26px;
            font-weight: bold;
            margin: 0;
        }

        .subline {
            font-size: 12px;
            color: #cbd5e1;
            margin-top: 6px;
        }

        .invoice-meta {
            text-align: right;
            margin-top: 12px;
        }

        .content {
            padding-top: 22px;
        }

        .grid {
            width: 100%;
            margin-bottom: 18px;
        }

        .grid td {
            width: 50%;
            vertical-align: top;
            padding: 14px;
            border: 1px solid #dbe2ea;
        }

        .label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 8px 0;
            color: #0f172a;
        }

        .muted {
            color: #475569;
            line-height: 1.6;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        .items th {
            background: #e2e8f0;
            color: #475569;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            padding: 10px;
            border: 1px solid #cbd5e1;
        }

        .items td {
            padding: 10px;
            border: 1px solid #dbe2ea;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .summary-wrap {
            margin-top: 18px;
        }

        .summary {
            width: 38%;
            margin-left: auto;
            border-collapse: collapse;
        }

        .summary td {
            padding: 10px;
            border: 1px solid #dbe2ea;
        }

        .summary .total-row {
            background: #0f172a;
            color: #ffffff;
            font-weight: bold;
        }

        .footer-note {
            margin-top: 20px;
            border: 1px solid #dbe2ea;
            padding: 14px;
            color: #475569;
            line-height: 1.6;
        }

        .children {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        .children td {
            width: 33.333%;
            vertical-align: top;
            border: 1px solid #dbe2ea;
            padding: 10px;
        }

        .qr {
            width: 86px;
            height: 86px;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="eyebrow">Tax Invoice</div>
        <div class="company">Roar & Rumble</div>
        <div class="subline">Play Area Invoice</div>

        <div class="invoice-meta">
            <div><strong>Invoice No:</strong> {{ $invoice->invoice_no }}</div>
            <div style="margin-top: 6px;"><strong>Invoice Date:</strong> {{ \Illuminate\Support\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</div>
        </div>
    </div>

    <div class="content">
        <table class="grid">
            <tr>
                <td>
                    <div class="label">From</div>
                    <p class="section-title">Roar & Rumble</p>
                    <div class="muted">
                        Indoor play area<br>
                        Play sessions, events, and family billing
                    </div>
                </td>
                <td>
                    <div class="label">Bill To</div>
                    <p class="section-title">{{ $invoice->customer->name }}</p>
                    <div class="muted">
                        {{ $invoice->customer->address ?: 'Customer address not available' }}<br>
                        Contact: {{ $invoice->customer->contact ?: 'N/A' }}<br>
                        Email: {{ $invoice->customer->email ?: 'N/A' }}
                        @if($invoice->playBill)
                            <br>Bill: {{ $invoice->playBill->bill_no }}
                            <br>Payment: {{ strtoupper($invoice->playBill->payment_mode) }}
                        @endif
                    </div>
                </td>
            </tr>
        </table>

        @if($invoice->customer->children->isNotEmpty())
            <div class="label">Child Details & QR References</div>
            <table class="children">
                <tr>
                    @foreach($invoice->customer->children as $child)
                        @if($loop->index > 0 && $loop->index % 3 === 0)
                            </tr><tr>
                        @endif
                        <td>
                            <strong>{{ $child->name }}</strong><br>
                            <span class="muted">
                                DOB: {{ optional($child->date_of_birth)->format('d M Y') ?: '-' }}<br>
                                Age: {{ $child->age !== null ? $child->age.' years' : '-' }}<br>
                                Customer ID: {{ $invoice->customer->id }}<br>
                                Child ID: {{ $child->id }}
                            </span>
                            @php($qrPath = $child->qr_code_path ? storage_path('app/public/' . $child->qr_code_path) : null)
                            @if($qrPath && file_exists($qrPath))
                                <br><img class="qr" src="{{ $qrPath }}" alt="QR {{ $child->name }}">
                            @endif
                        </td>
                    @endforeach
                </tr>
            </table>
        @endif

        <table class="items">
            <thead>
                <tr>
                    <th class="text-left">Service Description</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Rate</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                    <tr>
                        <td>{{ $item->description }}</td>
                        <td class="text-center">{{ number_format($item->qty, 2) }}</td>
                        <td class="text-right">INR {{ number_format($item->rate, 2) }}</td>
                        <td class="text-right">INR {{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary-wrap">
            <table class="summary">
                <tr>
                    <td>Subtotal</td>
                    <td class="text-right">INR {{ number_format($invoice->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td>Total Tax</td>
                    <td class="text-right">INR {{ number_format($invoice->total_tax, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td>Grand Total</td>
                    <td class="text-right">INR {{ number_format($invoice->grand_total, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="footer-note">
            Thank you for choosing Roar & Rumble. This invoice includes the play session billing and QR references generated for the children listed above.
        </div>
    </div>
</body>
</html>
