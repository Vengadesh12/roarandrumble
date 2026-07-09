<?php
namespace App\Services;

use App\Models\Ledger;
use App\Models\Transaction;

class AccountingService
{
    protected function createEntry($ledgerId, $debit, $credit, $desc, $refId, $refType)
    {
        Transaction::create([
            'ledger_id'   => $ledgerId,
            'debit'       => $debit,
            'credit'      => $credit,
            'date'        => now(),
            'description' => $desc,
            'ref_id'      => $refId,
            'ref_type'    => $refType,
        ]);
    }

    public function recordPayment($invoice, $amount, $mode, $paymentId)
    {
        $cashLedger = Ledger::firstOrCreate(
            ['name' => $mode],
            ['type' => 'asset']
        );

        $customerLedger = Ledger::firstOrCreate(
            ['name' => $invoice->customer->name],
            ['type' => 'asset']
        );

        // Debit Cash/Bank
        $this->createEntry($cashLedger->id, $amount, 0, 'Payment received', $paymentId, 'payment');

        // Credit Customer
        $this->createEntry($customerLedger->id, 0, $amount, 'Payment received', $paymentId, 'payment');
    }

    public function recordDebitNote($invoice, $amount, $noteId)
    {
        $customerLedger = Ledger::firstOrCreate(
            ['name' => $invoice->customer->name],
            ['type' => 'asset']
        );

        $salesLedger = Ledger::firstOrCreate(
            ['name' => 'Sales'],
            ['type' => 'income']
        );

        // Debit Customer
        $this->createEntry($customerLedger->id, $amount, 0, 'Debit Note', $noteId, 'debit_note');

        // Credit Sales
        $this->createEntry($salesLedger->id, 0, $amount, 'Debit Note', $noteId, 'debit_note');
    }

    public function recordCreditNote($invoice, $amount, $noteId)
    {
        $customerLedger = Ledger::firstOrCreate(
            ['name' => $invoice->customer->name],
            ['type' => 'asset']
        );

        $returnLedger = Ledger::firstOrCreate(
            ['name' => 'Sales Return'],
            ['type' => 'expense']
        );

        // Debit Sales Return
        $this->createEntry($returnLedger->id, $amount, 0, 'Credit Note', $noteId, 'credit_note');

        // Credit Customer
        $this->createEntry($customerLedger->id, 0, $amount, 'Credit Note', $noteId, 'credit_note');
    }

    public function reverseEntries($refId, $refType)
    {
        $entries = Transaction::where('ref_id', $refId)
            ->where('ref_type', $refType)
            ->get();

        foreach ($entries as $entry) {
            $this->createEntry(
                $entry->ledger_id,
                $entry->credit,
                $entry->debit,
                'Reversal',
                $refId,
                $refType . '_reversal'
            );
        }
    }

    public function recordInvoice($invoice)
    {
        $customerLedger = Ledger::firstOrCreate(
            ['name' => $invoice->customer->name],
            ['type' => 'asset']
        );

        $salesLedger = Ledger::firstOrCreate(
            ['name' => 'Sales'],
            ['type' => 'income']
        );

        // Debit Customer
        $this->createEntry(
            $customerLedger->id,
            $invoice->grand_total,
            0,
            'Invoice #' . $invoice->invoice_no,
            $invoice->id,
            'invoice'
        );

        // Credit Sales
        $this->createEntry(
            $salesLedger->id,
            0,
            $invoice->grand_total,
            'Invoice #' . $invoice->invoice_no,
            $invoice->id,
            'invoice'
        );
    }
}
