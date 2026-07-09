<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerRuleAcceptance;
use App\Services\WhatsappService;
use Illuminate\Http\Request;

class RulesController extends Controller
{

    public function sendOtp(Request $request)
    {
        $customer = Customer::findOrFail(
            $request->customer_id
        );

        $otp = rand(100000, 999999);

        CustomerRuleAcceptance::updateOrCreate(
            [
                'customer_id' => $customer->id,
            ],
            [
                'otp'         => $otp,
                'is_verified' => false,
            ]
        );

        WhatsappService::sendOtp(
            $customer->contact,
            $otp
        );

        return response()->json([
            'success' => true,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $record = CustomerRuleAcceptance::where(
            'customer_id',
            $request->customer_id
        )->first();

        if (! $record) {

            return response()->json([
                'success' => false,
            ]);
        }

        if ($record->otp != $request->otp) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP',
            ]);
        }

        $record->update([
            'is_verified' => true,
            'verified_at' => now(),
            'otp'         => null,
        ]);

        Customer::where(
            'id',
            $request->customer_id
        )->update([
            'rules_accepted'    => 1,
            'rules_accepted_at' => now(),
        ]);

        return response()->json([
            'success' => true,
        ]);
    }
}
