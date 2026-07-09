<?php
namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\PlayBill;
use App\Models\Session;
use App\Services\AccountingService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(): View
    {
        $sessions = Session::with(['customer', 'package', 'playBill'])
            ->latest()
            ->get();

        $bills = PlayBill::with(['customer', 'creator', 'session.package'])
            ->latest()
            ->get();

        $stats = [
            'total_bills' => $bills->count(),
            'collection' => $bills->sum('total_amount'),
            'cash'       => $bills->where('payment_mode', 'cash')->sum('total_amount'),
            'digital'    => $bills->whereIn('payment_mode', ['upi', 'card'])->sum('total_amount'),
        ];

        return view('billing.index', compact('sessions', 'bills', 'stats'));
    }

    public function store(Request $request, AccountingService $accounting): RedirectResponse
    {
        $data = $request->validate([
            'session_id'       => ['required', 'exists:sessions_manage,id'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'payment_mode'     => ['required', 'in:cash,upi,card'],
            'notes'            => ['nullable', 'string', 'max:2000'],
        ]);

        $session = Session::with(['customer', 'package', 'playBill'])->findOrFail($data['session_id']);

        if ($session->playBill) {
            return back()->with('error', 'Bill already generated for this session.');
        }

        $packageCost = (float) ($session->package->price ?? 0);
        $extraMinutes = $this->extraMinutes($session);
        $extraAmount = $this->extraAmount($session, $extraMinutes);
        $discountPercent = (float) ($data['discount_percent'] ?? 0);
        $subtotal = $packageCost + $extraAmount;
        $discountAmount = round($subtotal * ($discountPercent / 100), 2);
        $totalAmount = max(0, round($subtotal - $discountAmount, 2));

        DB::transaction(function () use ($session, $packageCost, $extraMinutes, $extraAmount, $discountPercent, $discountAmount, $totalAmount, $data, $accounting) {
            $bill = PlayBill::create([
                'bill_no'          => $this->nextBillNumber(),
                'session_id'       => $session->id,
                'customer_id'      => $session->customer_id,
                'package_cost'     => $packageCost,
                'extra_minutes'    => $extraMinutes,
                'extra_amount'     => $extraAmount,
                'discount_percent' => $discountPercent,
                'discount_amount'  => $discountAmount,
                'total_amount'     => $totalAmount,
                'payment_mode'     => $data['payment_mode'],
                'notes'            => $data['notes'] ?? null,
                'paid_at'          => now(),
                'created_by'       => $this->currentStaffId(),
            ]);

            $description = 'Play Session - ' . ($session->package->name ?? 'Session');
            if ($extraMinutes > 0) {
                $description .= ' + Extra ' . $extraMinutes . ' min';
            }

            $invoice = Invoice::create([
                'invoice_no' => Invoice::generateNextInvoiceNumber(),
                'invoice_date' => Carbon::today(),
                'customer_id' => $session->customer_id,
                'play_bill_id' => $bill->id,
                'currency' => 'INR',
                'exchange_rate' => 1,
                'subtotal' => $totalAmount,
                'total_tax' => 0,
                'grand_total' => $totalAmount,
                'status' => 'paid',
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $description,
                'qty' => 1,
                'rate' => $totalAmount,
                'total' => $totalAmount,
                'cgst' => 0,
                'sgst' => 0,
                'igst' => 0,
            ]);

            $bill->update(['invoice_id' => $invoice->id]);

            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $totalAmount,
                'payment_date' => Carbon::today(),
                'mode' => $data['payment_mode'],
            ]);

            $invoice->load('customer');
            $accounting->recordInvoice($invoice);
            $accounting->recordPayment($invoice, $totalAmount, $data['payment_mode'], $payment->id);
        });

        return back()->with('success', 'Bill and invoice generated successfully.');
    }

    private function extraMinutes(Session $session): int
    {
        $end = \Carbon\Carbon::parse($session->end_time);
        $actual = $session->actual_end_time
            ? \Carbon\Carbon::parse($session->actual_end_time)
            : now();

        if ($actual->lte($end)) {
            return 0;
        }

        return (int) ceil($end->diffInSeconds($actual) / 60);
    }

    private function extraAmount(Session $session, int $extraMinutes): float
    {
        if ($extraMinutes <= 0 || ! $session->package || (int) $session->package->duration <= 0) {
            return 0;
        }

        $ratePerMinute = (float) $session->package->price / (int) $session->package->duration;

        return round($extraMinutes * $ratePerMinute, 2);
    }

    private function nextBillNumber(): string
    {
        $prefix = 'RR-BILL-' . now()->format('Y') . '-';
        $latest = PlayBill::where('bill_no', 'like', $prefix . '%')->latest('id')->first();
        $next = $latest ? ((int) substr($latest->bill_no, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    private function currentStaffId(): ?int
    {
        return auth('staff')->id();
    }
}
