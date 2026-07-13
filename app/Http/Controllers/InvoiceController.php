<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Services\AccountingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('customer')->latest()->get();
        return view('invoice.index_new', compact('invoices'));
    }

    public function create()
    {
        $customers     = Customer::all();
        $nextInvoiceNo = Invoice::generateNextInvoiceNumber();

        return view('invoice.create', compact('customers', 'nextInvoiceNo'));
    }

    // public function store(Request $request, AccountingService $accounting)
    // {
    //     DB::beginTransaction();

    //     try {
    //         $validated = $request->validate([
    //             'invoice_date'        => ['required', 'date'],
    //             'customer_id'         => ['required', 'exists:customers,id'],
    //             'items'               => ['required', 'array', 'min:1'],
    //             'items.*.description' => ['required', 'string'],
    //             'items.*.qty'         => ['required', 'numeric', 'min:0.01'],
    //             'items.*.rate'        => ['required', 'numeric', 'min:0'],
    //         ]);

    //         $invoice = Invoice::create([
    //             'invoice_no'   => Invoice::generateNextInvoiceNumber(),
    //             'invoice_date' => $validated['invoice_date'],
    //             'customer_id'  => $validated['customer_id'],
    //             'status'       => 'pending',
    //         ]);

    //         $subtotal = 0;
    //         $tax = 0;

    //         foreach ($validated['items'] as $item) {
    //             $total = $item['qty'] * $item['rate'];
    //             $cgst = $total * 0.09;
    //             $sgst = $total * 0.09;

    //             InvoiceItem::create([
    //                 'invoice_id'  => $invoice->id,
    //                 'description' => $item['description'],
    //                 'qty'         => $item['qty'],
    //                 'rate'        => $item['rate'],
    //                 'total'       => $total,
    //                 'cgst'        => $cgst,
    //                 'sgst'        => $sgst,
    //             ]);

    //             $subtotal += $total;
    //             $tax += ($cgst + $sgst);
    //         }

    //         $invoice->update([
    //             'subtotal'    => $subtotal,
    //             'total_tax'   => $tax,
    //             'grand_total' => $subtotal + $tax,
    //         ]);

    //         // 🔥 ACCOUNTING ENTRY
    //         $invoice->load('customer');
    //         $accounting->recordInvoice($invoice);

    //         DB::commit();
    //         return redirect()->route('invoice.index')->with('success', 'Invoice Created');

    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return $e->getMessage();
    //     }
    // }

    public function store(Request $request, AccountingService $accounting)
    {
        DB::beginTransaction();

        try {

            $validated = $request->validate([
                'invoice_date'        => ['required', 'date'],
                'customer_id'         => ['required', 'exists:customers,id'],
                'gst_percentage'      => ['nullable', 'numeric', 'min:0'],
                'redeemed_points'     => ['nullable', 'integer', 'min:0'],

                'items'               => ['required', 'array', 'min:1'],
                'items.*.description' => ['required', 'string'],
                'items.*.qty'         => ['required', 'numeric', 'min:0.01'],
                'items.*.rate'        => ['required', 'numeric', 'min:0'],
            ]);

            $customer = Customer::findOrFail($validated['customer_id']);

            $gstPercentage  = $request->gst_percentage ?? 6;
            $redeemedPoints = $request->redeemed_points ?? 0;

            if ($redeemedPoints > $customer->loyalty_points) {
                throw new \Exception(
                    "Customer has only {$customer->loyalty_points} loyalty points."
                );
            }

            $invoice = Invoice::create([
                'invoice_no'      => Invoice::generateNextInvoiceNumber(),
                'invoice_date'    => $validated['invoice_date'],
                'customer_id'     => $validated['customer_id'],
                'status'          => 'pending',

                'gst_percentage'  => $gstPercentage,
                'redeemed_points' => $redeemedPoints,
            ]);

            $subtotal = 0;

            foreach ($validated['items'] as $item) {

                $total = $item['qty'] * $item['rate'];

                InvoiceItem::create([
                    'invoice_id'  => $invoice->id,
                    'description' => $item['description'],
                    'qty'         => $item['qty'],
                    'rate'        => $item['rate'],
                    'total'       => $total,

                    'cgst'        => 0,
                    'sgst'        => 0,
                    'igst'        => 0,
                ]);

                $subtotal += $total;
            }

            /*
        |--------------------------------------------------------------------------
        | GST Calculation
        |--------------------------------------------------------------------------
        */
            $gstAmount = ($subtotal * $gstPercentage) / 100;

            /*
        |--------------------------------------------------------------------------
        | Loyalty Points Calculation
        | 1 Point = ₹0.10
        |--------------------------------------------------------------------------
        */
            $pointsAmount = $redeemedPoints * 0.10;

            /*
        |--------------------------------------------------------------------------
        | Grand Total
        |--------------------------------------------------------------------------
        */
            $grandTotal = max(
                0,
                ($subtotal + $gstAmount) - $pointsAmount
            );

            $invoice->update([
                'subtotal'      => $subtotal,
                'total_tax'     => $gstAmount,
                'points_amount' => $pointsAmount,
                'grand_total'   => $grandTotal,
            ]);

            /*
        |--------------------------------------------------------------------------
        | Deduct Customer Points
        |--------------------------------------------------------------------------
        */
            if ($redeemedPoints > 0) {

                $customer->decrement(
                    'loyalty_points',
                    $redeemedPoints
                );

                $customer->increment(
                    'total_redeemed_points',
                    $redeemedPoints
                );
            }

            /*
        |--------------------------------------------------------------------------
        | Accounting Entry
        |--------------------------------------------------------------------------
        */
            $invoice->load('customer');

            $accounting->recordInvoice($invoice);

            DB::commit();

            return redirect()
                ->route('invoice.index')
                ->with('success', 'Invoice Created Successfully');

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Failed to create invoice', ['exception' => $e]);

            return back()
                ->withInput()
                ->withErrors([
                    'invoice' => $e->getMessage(),
                ]);
        }
    }

    public function show($id)
    {
        $invoice = Invoice::with('customer.children', 'items', 'payments', 'playBill.session.package')->findOrFail($id);
        return view('invoice.show_new', compact('invoice'));
    }

    public function edit($id)
    {
        $invoice   = Invoice::with('items')->findOrFail($id);
        $customers = Customer::all();
        return view('invoice.edit', compact('invoice', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);

        $validated = $request->validate([
            'invoice_date'        => ['required', 'date'],
            'customer_id'         => ['required', 'exists:customers,id'],
            'status'              => ['required', 'in:pending,partial,paid,dropped'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.qty'         => ['required', 'numeric', 'min:0.01'],
            'items.*.rate'        => ['required', 'numeric', 'min:0'],
        ]);

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $tax      = 0;

            $invoice->update([
                'invoice_date' => $validated['invoice_date'],
                'customer_id'  => $validated['customer_id'],
                'status'       => $validated['status'],
            ]);

            $invoice->items()->delete();

            foreach ($validated['items'] as $item) {
                $total = $item['qty'] * $item['rate'];
                $cgst  = $total * 0.09;
                $sgst  = $total * 0.09;

                InvoiceItem::create([
                    'invoice_id'  => $invoice->id,
                    'description' => $item['description'],
                    'qty'         => $item['qty'],
                    'rate'        => $item['rate'],
                    'total'       => $total,
                    'cgst'        => $cgst,
                    'sgst'        => $sgst,
                ]);

                $subtotal += $total;
                $tax      += ($cgst + $sgst);
            }

            $invoice->update([
                'subtotal'    => $subtotal,
                'total_tax'   => $tax,
                'grand_total' => $subtotal + $tax,
            ]);

            DB::commit();

            return redirect()->route('invoice.index')->with('success', 'Invoice Updated');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to update invoice', ['invoice_id' => $id, 'exception' => $e]);

            return back()
                ->withInput()
                ->withErrors(['invoice' => 'Unable to update invoice. ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();
        return back()->with('success', 'Invoice deleted');
    }

    public function download($id)
    {
        $invoice = Invoice::with('customer.children', 'items', 'payments', 'playBill.session.package')->findOrFail($id);
        $pdf     = Pdf::loadView('invoice.pdf', compact('invoice'))
            ->setPaper('a4');

        return $pdf->download('invoice_' . $invoice->invoice_no . '.pdf');
    }
}
