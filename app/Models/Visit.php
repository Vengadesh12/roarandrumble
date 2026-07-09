<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'customer_id',
        'visited_at',
        'checked_out_at',
        'notes',
    ];

    protected $casts = [
        'visited_at'     => 'datetime',
        'checked_out_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
