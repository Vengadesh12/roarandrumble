<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'charge_id',
        'description',
        'qty',
        'rate',
        'total',
        'cgst',
        'sgst',
        'igst',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
