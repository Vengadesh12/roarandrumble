<?php
namespace App\Models;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use App\Models\Package;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerChild extends Model
{
    protected $fillable = [
        'customer_id',
        'name',
        'date_of_birth',
        'age',
        'qr_token',
        'qr_code_path',
        'qr_generated_at',
        'type',
        'package_id'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'qr_generated_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function generateQrCode(): string
    {
        if ($this->qr_token && $this->qr_code_path && Storage::disk('public')->exists($this->qr_code_path)) {
            return $this->qr_token;
        }

        if (! Storage::disk('public')->exists('child-qrcodes')) {
            Storage::disk('public')->makeDirectory('child-qrcodes');
        }

        do {
            $token = Str::random(64);
        } while (self::where('qr_token', $token)->exists());

        $payload = json_encode([
            'customer_id' => $this->customer_id,
            'child_id' => $this->id,
            'child_name' => $this->name,
            'token' => $token,
        ]);

        $fileName = 'child_' . $this->customer_id . '_' . $this->id . '_' . time() . '.svg';
        $qrPath = 'child-qrcodes/' . $fileName;

        $renderer = new ImageRenderer(new RendererStyle(300), new SvgImageBackEnd());
        $writer = new Writer($renderer);

        Storage::disk('public')->put($qrPath, $writer->writeString($payload));

        $this->forceFill([
            'qr_token' => $token,
            'qr_code_path' => $qrPath,
            'qr_generated_at' => now(),
        ])->save();

        return $token;
    }
}
