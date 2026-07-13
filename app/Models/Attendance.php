<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'work_date',
        'check_in',
        'check_out',
        'worked_hours',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'check_in' => 'datetime',
            'check_out' => 'datetime',
            'worked_hours' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Compute the number of worked hours between check-in and check-out.
     * Returns 0 when either timestamp is missing.
     */
    public function calculateWorkedHours(): float
    {
        if (! $this->check_in || ! $this->check_out) {
            return 0.0;
        }

        $checkIn = Carbon::parse($this->check_in);
        $checkOut = Carbon::parse($this->check_out);

        if ($checkOut->lessThanOrEqualTo($checkIn)) {
            return 0.0;
        }

        return round($checkIn->diffInMinutes($checkOut) / 60, 2);
    }

    public function isCheckedIn(): bool
    {
        return $this->check_in !== null && $this->check_out === null;
    }
}
