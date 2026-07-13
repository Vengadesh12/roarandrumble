<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRuleAcceptance extends Model
{
    protected $fillable = [
        'customer_id',
        'otp',
        'otp_hash',
        'failed_attempts',
        'is_verified',
        'verified_at',
        'otp_sent_at',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
            'otp_sent_at' => 'datetime',
            'failed_attempts' => 'integer',
        ];
    }
}
