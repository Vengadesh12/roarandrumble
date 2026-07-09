<?php

namespace App\Models;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'contact',
        'email',
        'address',
        'children_count',
        'child_name',
        'age',
        'qr_token',
        'credit_seconds',
        'loyalty_points',
        'total_earned_points',
        'total_redeemed_points',
        'qr_code_path',
        'qr_generated_at',
        'qr_expired_at',
        'qr_is_expired',
        'created_by',
        'remaining_minutes',
        'remaining_package_earned',
        'remaining_package_claimed',
        'remaining_package_expiry',
        'rules_accepted',
        'rules_accepted_at'
    ];

    protected $casts = [
        'remaining_minutes' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($customer) {
            if (! $customer->created_by) {
                $customer->created_by = self::resolveCreatedBy();
            }
        });

        static::updating(function ($customer) {
            if (! $customer->created_by) {
                $customer->created_by = self::resolveCreatedBy();
            }
        });
    }

    protected static function resolveCreatedBy(): ?int
    {
        return auth('staff')->id() ?? auth()->id();
    }

    public function creator()
    {
        return $this->belongsTo(Staff::class, 'created_by');
    }

    public function children()
    {
        return $this->hasMany(CustomerChild::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class)->latest('visited_at');
    }

    public function playBills()
    {
        return $this->hasMany(PlayBill::class);
    }

    public function loyaltyTransactions()
    {
        return $this->hasMany(Loyalty_trans::class, 'customer_id');
    }

    public function activeVisit()
    {
        return $this->hasOne(Visit::class)
            ->whereNull('checked_out_at')
            ->latestOfMany('visited_at');
    }

    public function generateSessionQr(): string
    {
        if (
            $this->qr_token &&
            ! $this->qr_is_expired &&
            $this->qr_code_path &&
            Storage::disk('public')->exists($this->qr_code_path)
        ) {
            return $this->qr_token;
        }

        do {
            $token = Str::random(64);
        } while (self::where('qr_token', $token)->exists());

        $fileName = 'customer_' . $this->id . '_' . time() . '.svg';
        $qrPath   = 'customer-qrcodes/' . $fileName;

        $renderer = new ImageRenderer(
            new RendererStyle(300),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);
        $qrSvg  = $writer->writeString($token);

        Storage::disk('public')->put($qrPath, $qrSvg);

        $this->forceFill([
            'qr_token'        => $token,
            'qr_code_path'    => $qrPath,
            'qr_generated_at' => now(),
            'qr_expired_at'   => null,
            'qr_is_expired'   => false,
        ])->save();

        return $token;
    }
}
