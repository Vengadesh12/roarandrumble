<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Session extends Model
{
    protected $table    = 'sessions_manage';
    protected $fillable = [
        'customer_id',
        'package_id',
        'package_name',
        'package_price',
        'package_id_above_2',
        'package_name_above_2',
        'package_price_above_2',
        'package_id_below_2',
        'package_name_below_2',
        'package_price_below_2',
        'package_id_adult',
        'package_name_adult',
        'package_price_adult',
        'start_time',
        'end_time',
        'actual_end_time',
        'is_paused',
        'paused_at',
        'total_paused_seconds',
        'is_active',
        'used_seconds',
        'extra_seconds',
        'extra_amount',
        'qr_token',
        'qr_checked_in_at',
        'qr_checked_out_at',
        'created_by',
        'is_remaining_package',
        'remaining_minutes_used',
    ];

    protected $casts = [
        'start_time'           => 'datetime',
        'end_time'             => 'datetime',
        'actual_end_time'      => 'datetime',
        'paused_at'            => 'datetime',
        'qr_checked_in_at'     => 'datetime',
        'qr_checked_out_at'    => 'datetime',
        'is_paused'            => 'boolean',
        'is_active'            => 'boolean',
        'total_paused_seconds' => 'integer',
        'used_seconds'         => 'integer',
        'extra_seconds'        => 'integer',
        'extra_amount'         => 'decimal:2',
    ];

    protected static function booted()
    {
        static::creating(function ($session) {
            if (! $session->created_by) {
                $session->created_by = self::resolveCreatedBy();
            }
        });

        static::updating(function ($session) {
            if (! $session->created_by) {
                $session->created_by = self::resolveCreatedBy();
            }
        });
    }

    protected static function resolveCreatedBy(): ?int
    {
        return auth('staff')->id() ?? auth()->id();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(Staff::class, 'created_by');
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function playBill()
    {
        return $this->hasOne(PlayBill::class, 'session_id');
    }

    /**
     * Return an array of child IDs mapped to this session via the latest PlayBill notes.
     * If none are found, returns an empty array.
     *
     * @return \Illuminate\Database\Eloquent\Collection|array
     */
    public function mappedChildIds()
    {
        $bill = $this->playBill()->latest()->first();
        if (! $bill) return [];

        return $bill->getChildIdsFromNotes();
    }

    /**
     * Return Eloquent collection of CustomerChild models mapped to this session via PlayBill notes.
     */
    public function mappedChildren()
    {
        $ids = $this->mappedChildIds();
        if (empty($ids)) return collect();

        return \App\Models\CustomerChild::whereIn('id', $ids)->get();
    }

    public function ensureQrToken(): string
    {
        if ($this->qr_token) {
            return $this->qr_token;
        }

        do {
            $token = Str::random(48);
        } while (self::where('qr_token', $token)->exists());

        $this->forceFill(['qr_token' => $token])->save();

        return $token;
    }

    public function isQrPending(): bool
    {
        return (bool) $this->qr_token
            && $this->qr_checked_in_at === null
            && $this->actual_end_time === null;
    }

    public function isQrClosed(): bool
    {
        return $this->qr_checked_out_at !== null || $this->actual_end_time !== null;
    }

    public function getUsedTime()
    {
        $end = $this->actual_end_time ?? now();
        return Carbon::parse($this->start_time)
            ->diffInSeconds($end) - $this->total_paused_seconds;
    }

    public function getTotalTime()
    {
        return Carbon::parse($this->start_time)
            ->diffInSeconds($this->end_time);
    }

    public function getRemainingTime()
    {
        $remaining = Carbon::parse($this->end_time)
            ->diffInSeconds(now(), false);

        return max($remaining, 0);
    }

    public function getExtraTime()
    {
        $end = Carbon::parse($this->end_time);
        $now = $this->actual_end_time ?? now();

        if ($now <= $end) {
            return 0;
        }

        return $end->diffInSeconds($now);
    }

    // public function calculateTimes()
    // {
    //     $start  = Carbon::parse($this->start_time);
    //     $end    = Carbon::parse($this->end_time);
    //     $actual = Carbon::parse($this->actual_end_time ?? now());

    //     $used    = $start->diffInSeconds($actual);
    //     $allowed = $start->diffInSeconds($end);

    //     return [
    //         'used'      => $used,
    //         'allowed'   => $allowed,
    //         'extra'     => max(0, $used - $allowed),
    //         'remaining' => max(0, $allowed - $used),
    //     ];
    // }
    
    public function calculateTimes()
    {
        $start  = Carbon::parse($this->start_time);
        $end    = Carbon::parse($this->end_time);
        $actual = Carbon::parse($this->actual_end_time ?? now());
    
        $used = $start->diffInSeconds($actual);
    
        $allowed = $start->diffInSeconds($end);
    
        $remaining = 0;
        $extra = 0;
    
        if ($actual->lt($end)) {
    
            $remaining = $actual->diffInSeconds($end);
    
        } else {
    
            $extra = $end->diffInSeconds($actual);
        }
    
        return [
            'used'      => $used,
            'allowed'   => $allowed,
            'extra'     => $extra,
            'remaining' => $remaining,
        ];
    }
}
