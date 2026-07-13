<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlayBill extends Model
{
    protected $fillable = [
        'bill_no',
        'session_id',
        'customer_id',
        'invoice_id',
        'package_cost',
        'extra_minutes',
        'extra_amount',
        'discount_percent',
        'discount_amount',
        'total_amount',
        'payment_mode',
        'notes',
        'paid_at',
        'created_by',
        
        'socks_price',
        'socks_qty',
        'socks_total',
        
        'adult_socks_price',
        'adult_socks_qty',
        'adult_socks_total',
        'kids_socks_price',
        'kids_socks_qty',
        'kids_socks_total',
        
        'extra_package_name_1',
        'extra_package_price_1',
        'extra_package_qty_1',
        
        'extra_package_name_2',
        'extra_package_price_2',
        'extra_package_qty_2',
        'above2_count',
        'below2_count',
        'adults_count',
        'above2_total',
        'below2_total',
        'adults_total',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function session()
    {
        return $this->belongsTo(Session::class, 'session_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(Staff::class, 'created_by');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Parse the notes field which may contain JSON mapping.
     * Returns associative array when JSON present, otherwise returns ['billing_notes' => (string) notes].
     */
    public function parseNotes(): array
    {
        if (! $this->notes) {
            return [];
        }

        // try to decode JSON
        $decoded = json_decode($this->notes, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        // fallback to legacy string
        return ['billing_notes' => $this->notes];
    }

    public function getChildIdsFromNotes(): array
    {
        $data = $this->parseNotes();
        return isset($data['child_ids']) && is_array($data['child_ids']) ? $data['child_ids'] : [];
    }

    public function getPackageIdsFromNotes(): array
    {
        $data = $this->parseNotes();
        return $data['packages'] ?? [];
    }

    public static function generateNextBillNumber(): string
    {
        $prefix = 'RR-BILL-' . now()->format('Y') . '-';
        $latest = static::where('bill_no', 'like', $prefix . '%')->latest('id')->first();
        $next   = $latest ? ((int) substr($latest->bill_no, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
