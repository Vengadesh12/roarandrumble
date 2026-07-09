<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffLoginLog extends Model
{
    protected $fillable = [
        'staff_id',
        'login_at',
        'logout_at',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'login_at' => 'datetime',
        'logout_at' => 'datetime',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
