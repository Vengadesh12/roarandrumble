<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerRuleAcceptance;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class RulesController extends Controller
{
    private const OTP_EXPIRY_MINUTES = 10;

    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
        ]);

        $rateLimitKey = 'rules-otp-send:'.$validated['customer_id'];

        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            return response()->json([
                'success' => false,
                'message' => 'Please wait before requesting another OTP.',
            ], 429);
        }

        $customer = Customer::findOrFail($validated['customer_id']);
        $otp = random_int(100000, 999999);

        $record = CustomerRuleAcceptance::updateOrCreate(
            [
                'customer_id' => $customer->id,
            ],
            [
                'otp' => null,
                'otp_hash' => Hash::make((string) $otp),
                'is_verified' => false,
                'verified_at' => null,
                'otp_sent_at' => now(),
                'failed_attempts' => 0,
                'ip_address' => $request->ip(),
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            ]
        );

        if (! WhatsappService::sendOtp(
            $customer->contact,
            $otp
        )) {
            $record->update([
                'otp_hash' => null,
                'otp_sent_at' => null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to send OTP.',
            ], 502);
        }

        RateLimiter::hit($rateLimitKey, self::OTP_EXPIRY_MINUTES * 60);

        return response()->json([
            'success' => true,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'otp' => ['required', 'digits:6'],
        ]);

        $rateLimitKey = 'rules-otp-verify:'.$validated['customer_id'].':'.$request->ip();

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            return response()->json([
                'success' => false,
                'message' => 'Too many attempts. Request a new OTP.',
            ], 429);
        }

        $verified = DB::transaction(function () use ($validated, $rateLimitKey) {
            $record = CustomerRuleAcceptance::where('customer_id', $validated['customer_id'])
                ->lockForUpdate()
                ->first();

            if (
                ! $record
                || $record->is_verified
                || ! $record->otp_hash
                || ! $record->otp_sent_at
                || $record->otp_sent_at->lt(now()->subMinutes(self::OTP_EXPIRY_MINUTES))
                || $record->failed_attempts >= 5
            ) {
                RateLimiter::hit($rateLimitKey, self::OTP_EXPIRY_MINUTES * 60);

                return false;
            }

            if (! Hash::check((string) $validated['otp'], $record->otp_hash)) {
                $record->increment('failed_attempts');
                RateLimiter::hit($rateLimitKey, self::OTP_EXPIRY_MINUTES * 60);

                return false;
            }

            $record->update([
                'is_verified' => true,
                'verified_at' => now(),
                'otp' => null,
                'otp_hash' => null,
                'failed_attempts' => 0,
            ]);

            Customer::where('id', $validated['customer_id'])->update([
                'rules_accepted' => 1,
                'rules_accepted_at' => now(),
            ]);

            RateLimiter::clear($rateLimitKey);

            return true;
        });

        if (! $verified) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP.',
            ], 422);
        }

        return response()->json([
            'success' => true,
        ]);
    }
}
