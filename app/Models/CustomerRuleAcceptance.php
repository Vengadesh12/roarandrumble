<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRuleAcceptance extends Model
{
    protected $fillable = [
        'customer_id',
        'otp',
        'is_verified',
        'verified_at',
        'otp_sent_at',
        'ip_address',
        'user_agent',
        
        // 'rules_accepted',
        // 'rules_accepted_at'
    ];
}
