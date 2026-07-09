<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Staff extends Authenticatable
{
    use Notifiable;

    protected $table = 'staffs';

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'username',
        'password',
        'role',
        'status',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    public function isActive(): bool
    {
        return in_array($this->status, [1, '1', true, 'active'], true);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class, 'created_by');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class, 'created_by');
    }

    public function playBills(): HasMany
    {
        return $this->hasMany(PlayBill::class, 'created_by');
    }
    
    public function loginLogs()
    {
        return $this->hasMany(StaffLoginLog::class);
    }
}
