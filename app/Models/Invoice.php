<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_no',
        'invoice_date',
        'customer_id',
        'shipment_id',
        'play_bill_id',
        'currency',
        'exchange_rate',
        'subtotal',
        'gst_percentage',
        'redeemed_points',
        'points_amount',
        'total_tax',
        'grand_total',
        'status',
        'discount_amount',
        'discount_percent'
    ];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function playBill()
    {
        return $this->hasOne(PlayBill::class);
    }

    public function getPaidAmountAttribute()
    {
        return $this->payments()->sum('amount');
    }

    public function getBalanceAttribute()
    {
        return $this->grand_total - $this->paid_amount;
    }

    public static function generateNextInvoiceNumber(?string $date = null): string
    {
        $invoiceDate = $date ? Carbon::parse($date) : now();
        $year        = $invoiceDate->format('Y');
        $prefix      = "RR-BILL-{$year}-";

        $latestInvoice = static::where('invoice_no', 'like', $prefix . '%')
            ->latest('id')
            ->first();

        $nextSequence = 1;

        if ($latestInvoice) {
            $lastSequence = (int) substr($latestInvoice->invoice_no, -4);
            $nextSequence = $lastSequence + 1;
        }

        return $prefix . str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }

    public function syncStatus(): void
    {
        $paid = $this->payments()->sum('amount');

        if ($paid == 0) {
            $status = 'pending';
        } elseif ($paid < $this->grand_total) {
            $status = 'partial';
        } else {
            $status = 'paid';
        }

        $this->update(['status' => $status]);
    }
}
