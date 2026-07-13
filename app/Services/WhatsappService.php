<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    private static function formatMobile($mobile)
    {
        $mobile = preg_replace('/[^0-9]/', '', $mobile);

        if (! str_starts_with($mobile, '91')) {
            $mobile = '91'.$mobile;
        }

        return $mobile;
    }

    public static function sendRegistrationMessage(
        $mobile,
        $customerName,
        $invoiceNo,
        $invoiceDate,
        $grandTotal,
        $children,
        $qrUrl
    ) {
        $token = (string) config('services.whatsapp.token');

        $mobile = self::formatMobile($mobile);

        try {

            $payload = [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $mobile,
                'type' => 'template',
                'template' => [
                    'name' => 'create_customer',
                    'language' => [
                        'code' => 'en',
                    ],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => [
                                [
                                    'type' => 'text',
                                    'text' => $customerName,
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $invoiceNo,
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $invoiceDate,
                                ],
                                [
                                    'type' => 'text',
                                    'text' => number_format($grandTotal, 2),
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $children,
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $qrUrl,
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            $response = Http::withToken($token)
                ->acceptJson()
                ->post(
                    (string) config('services.whatsapp.endpoint'),
                    $payload
                );

            Log::info('WhatsApp Template Response', [
                'status' => $response->status(),
            ]);

            return $response->successful();

        } catch (\Exception $e) {

            Log::error('WhatsApp Template Error', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public static function sendQrImage(
        $mobile,
        $imageUrl,
        $childName = ''
    ) {
        $token = (string) config('services.whatsapp.token');

        $mobile = self::formatMobile($mobile);

        try {

            $payload = [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $mobile,
                'type' => 'image',
                'image' => [
                    'link' => $imageUrl,
                    'caption' => 'QR Code - '.$childName,
                ],
            ];

            $response = Http::withToken($token)
                ->acceptJson()
                ->post(
                    (string) config('services.whatsapp.endpoint'),
                    $payload
                );

            Log::info('QR Image Response', [
                'status' => $response->status(),
            ]);

            return $response->successful();

        } catch (\Exception $e) {

            Log::error('QR Image Error', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public static function sendFoodOrderMessage(
        $mobile,
        $customerName,
        $orderNo,
        $orderDate,
        $products,
        $totalAmount,
        $status
    ) {
        $token = (string) config('services.whatsapp.token');

        $mobile = preg_replace('/[^0-9]/', '', $mobile);

        if (! str_starts_with($mobile, '91')) {
            $mobile = '91'.$mobile;
        }

        try {

            $payload = [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $mobile,
                'type' => 'template',
                'template' => [
                    'name' => 'food_order_created',
                    'language' => [
                        'code' => 'en',
                    ],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => [

                                [
                                    'type' => 'text',
                                    'text' => $customerName,
                                ],

                                [
                                    'type' => 'text',
                                    'text' => $orderNo,
                                ],

                                [
                                    'type' => 'text',
                                    'text' => $orderDate,
                                ],

                                [
                                    'type' => 'text',
                                    'text' => $products,
                                ],

                                [
                                    'type' => 'text',
                                    'text' => number_format($totalAmount, 2),
                                ],

                                [
                                    'type' => 'text',
                                    'text' => $status,
                                ],

                            ],
                        ],
                    ],
                ],
            ];

            $response = Http::withToken($token)
                ->acceptJson()
                ->post(
                    (string) config('services.whatsapp.endpoint'),
                    $payload
                );

            Log::info('Food Order WhatsApp', [
                'status' => $response->status(),
            ]);

            return $response->successful();

        } catch (\Exception $e) {

            Log::error('Food Order WhatsApp Error', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public static function sendPlayRulesLink(
        $mobile,
        $customerName,
        $customerId
    ) {
        $token = (string) config('services.whatsapp.token');

        $mobile = preg_replace('/[^0-9]/', '', $mobile);

        if (! str_starts_with($mobile, '91')) {
            $mobile = '91'.$mobile;
        }

        try {

            $payload = [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $mobile,
                'type' => 'template',
                'template' => [
                    'name' => 'play_rules_link',
                    'language' => [
                        'code' => 'en',
                    ],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => [
                                [
                                    'type' => 'text',
                                    'text' => $customerName,
                                ],
                                [
                                    'type' => 'text',
                                    'text' => 'https://roarandrumble.in/rules.html?customer_id='.$customerId,
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            $response = Http::withToken($token)
                ->acceptJson()
                ->post(
                    (string) config('services.whatsapp.endpoint'),
                    $payload
                );

            Log::info('Play Rules Response', [
                'status' => $response->status(),
            ]);

            return $response->successful();

        } catch (\Exception $e) {

            Log::error('Play Rules Error', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public static function sendOtp($mobile, $otp)
    {
        $token = (string) config('services.whatsapp.token');

        $mobile = self::formatMobile($mobile);

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $mobile,
            'type' => 'template',
            'template' => [
                'name' => 'customer_auth',
                'language' => [
                    'code' => 'en',
                ],
                'components' => [
                    [
                        'type' => 'body',
                        'parameters' => [
                            [
                                'type' => 'text',
                                'text' => (string) $otp,
                            ],
                        ],
                    ],
                    [
                        'type' => 'button',
                        'sub_type' => 'url',
                        'index' => '0',
                        'parameters' => [
                            [
                                'type' => 'text',
                                'text' => (string) $otp,
                            ],
                        ],
                    ],
                ],
            ],
        ];

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->post(
                    (string) config('services.whatsapp.endpoint'),
                    $payload
                );
        } catch (\Throwable $exception) {
            Log::error('OTP request failed', [
                'exception_type' => $exception::class,
            ]);

            return false;
        }

        Log::info('OTP Response', [
            'status' => $response->status(),
        ]);

        return $response->successful();
    }
}
