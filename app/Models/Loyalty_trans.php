<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loyalty_trans extends Model
{
    protected $table = 'loyalty_trans';
    protected $fillable = [
        'customer_id',
        'points',
        'type',
        'source',
        'description',
    ];
}
