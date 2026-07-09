<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'ledger_id',
        'debit',
        'credit',
        'date',
        'description',
        'ref_id',
        'ref_type',
    ];

    public function ledger()
    {
        return $this->belongsTo(Ledger::class);
    }
}
