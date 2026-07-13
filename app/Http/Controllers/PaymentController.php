<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('invoice.customer')->latest()->get();

        return view('payment.index', compact('payments'));
    }

    public function create()
    {
        $invoices = Invoice::with('customer')->get();

        return view('payment.create', compact('invoices'));
    }

    // public function store(Request $request)
    // {
    //     DB::beginTransaction();

    //     try {
    //         $invoice = Invoice::findOrFail($request->invoice_id);
    //         Payment::create([
    //             'invoice_id'   => $invoice->id,
    //             'amount'       => $request->amount,
    //             'payment_date' => $request->payment_date,
    //             'mode'         => $request->mode,
    //         ]);

    //         $paid = $invoice->payments()->sum('amount');

    //         if ($paid == 0) {
    //             $status = 'pending';
    //         } elseif ($paid < $invoice->grand_total) {
    //             $status = 'partial';
    //         } else {
    //             $status = 'paid';
    //         }

    //         $invoice->update(['status' => $status]);

    //         DB::commit();
    //         return back()->with('success', 'Payment added');

    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return $e->getMessage();
    //     }
    // }

    public function store(Request $request, AccountingService $accounting)
    {
        $validated = $request->validate([
            'invoice_id' => ['required', 'integer', 'exists:invoices,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'mode' => ['required', Rule::in(['Cash', 'Bank', 'UPI'])],
        ]);

        DB::beginTransaction();

        try {
            $invoice = Invoice::with('customer')->lockForUpdate()->findOrFail($validated['invoice_id']);
            $balance = $invoice->grand_total - $invoice->payments()->sum('amount');

            if ($validated['amount'] > $balance) {
                DB::rollback();

                return back()->withInput()->with('error', 'Payment amount exceeds invoice balance');
            }

            $payment = Payment::create($validated);

            $accounting->recordPayment($invoice, $validated['amount'], $validated['mode'], $payment->id);

            $this->updateInvoiceStatus($invoice);

            DB::commit();

            // return back()->with('success', 'Payment added');
            return redirect()->route('payment.index')->with('success', 'Payment added');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Payment creation failed', ['exception_type' => $e::class]);

            return back()->withInput()->with('error', 'Unable to add payment.');
        }
    }

    protected function updateInvoiceStatus($invoice)
    {
        $paid = $invoice->payments()->sum('amount');

        if ($paid == 0) {
            $status = 'pending';
        } elseif ($paid < $invoice->grand_total) {
            $status = 'partial';
        } else {
            $status = 'paid';
        }

        $invoice->update(['status' => $status]);
    }

    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $invoices = Invoice::all();

        return view('payment.edit', compact('payment', 'invoices'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'mode' => ['required', Rule::in(['Cash', 'Bank', 'UPI'])],
        ]);

        DB::beginTransaction();

        try {
            $payment = Payment::lockForUpdate()->findOrFail($id);
            $invoice = Invoice::lockForUpdate()->findOrFail($payment->invoice_id);

            $paid = $invoice->payments()->where('id', '!=', $payment->id)->sum('amount');
            $balance = $invoice->grand_total - $paid;

            if ($validated['amount'] > $balance) {
                DB::rollback();

                return back()->with('error', 'Updated amount exceeds allowed balance');
            }

            $payment->update($validated);

            $newPaid = $invoice->payments()->sum('amount');

            if ($newPaid == 0) {
                $status = 'pending';
            } elseif ($newPaid < $invoice->grand_total) {
                $status = 'partial';
            } else {
                $status = 'paid';
            }

            $invoice->update(['status' => $status]);

            DB::commit();

            return redirect()->route('payment.index')->with('success', 'Payment updated');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Payment update failed', ['exception_type' => $e::class]);

            return back()->withInput()->with('error', 'Unable to update payment.');
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $payment = Payment::lockForUpdate()->findOrFail($id);
            $invoice = Invoice::lockForUpdate()->findOrFail($payment->invoice_id);
            $payment->delete();

            $paid = $invoice->payments()->sum('amount');

            if ($paid == 0) {
                $status = 'pending';
            } elseif ($paid < $invoice->grand_total) {
                $status = 'partial';
            } else {
                $status = 'paid';
            }

            $invoice->update(['status' => $status]);

            DB::commit();

            return back()->with('success', 'Payment deleted');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Payment deletion failed', ['exception_type' => $e::class]);

            return back()->with('error', 'Unable to delete payment.');
        }
    }
}
