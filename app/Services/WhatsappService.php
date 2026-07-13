<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    private const ENDPOINT = 'https://whatsappai.neophrontech.com/v22.0/1154109054455811/messages';

    private static function formatMobile($mobile)
    {
        $mobile = preg_replace('/[^0-9]/', '', $mobile);

        if (! str_starts_with($mobile, '91')) {
            $mobile = '91' . $mobile;
        }

        return $mobile;
    }

    private static function post(array $payload)
    {
        return Http::withoutVerifying()
            ->withHeaders([
                'authorization' => 'Bearer ' . env('WHATSAPP_TOKEN'),
                'content-type'  => 'application/json',
            ])
            ->post(self::ENDPOINT, $payload);
    }

    private static function dispatch(array $payload, string $label): bool
    {
        try {
            Log::info($label . ' Payload', $payload);

            $response = self::post($payload);

            Log::info($label . ' Response', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error($label . ' Error', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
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
        $payload = [
            "messaging_product" => "whatsapp",
            "recipient_type"    => "individual",
            "to"                => self::formatMobile($mobile),
            "type"              => "template",
            "template"          => [
                "name"       => "create_customer",
                "language"   => [
                    "code" => "en",
                ],
                "components" => [
                    [
                        "type"       => "body",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => $customerName,
                            ],
                            [
                                "type" => "text",
                                "text" => $invoiceNo,
                            ],
                            [
                                "type" => "text",
                                "text" => $invoiceDate,
                            ],
                            [
                                "type" => "text",
                                "text" => number_format($grandTotal, 2),
                            ],
                            [
                                "type" => "text",
                                "text" => $children,
                            ],
                            [
                                "type" => "text",
                                "text" => $qrUrl,
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return self::dispatch($payload, 'WhatsApp Template');
    }

    public static function sendQrImage(
        $mobile,
        $imageUrl,
        $childName = ''
    ) {
        $payload = [
            "messaging_product" => "whatsapp",
            "recipient_type"    => "individual",
            "to"                => self::formatMobile($mobile),
            "type"              => "image",
            "image"             => [
                "link"    => $imageUrl,
                "caption" => "QR Code - " . $childName,
            ],
        ];

        return self::dispatch($payload, 'QR Image');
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
        $payload = [
            "messaging_product" => "whatsapp",
            "recipient_type"    => "individual",
            "to"                => self::formatMobile($mobile),
            "type"              => "template",
            "template"          => [
                "name"       => "food_order_created",
                "language"   => [
                    "code" => "en",
                ],
                "components" => [
                    [
                        "type"       => "body",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => $customerName,
                            ],
                            [
                                "type" => "text",
                                "text" => $orderNo,
                            ],
                            [
                                "type" => "text",
                                "text" => $orderDate,
                            ],
                            [
                                "type" => "text",
                                "text" => $products,
                            ],
                            [
                                "type" => "text",
                                "text" => number_format($totalAmount, 2),
                            ],
                            [
                                "type" => "text",
                                "text" => $status,
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return self::dispatch($payload, 'Food Order WhatsApp');
    }

    public static function sendPlayRulesLink(
        $mobile,
        $customerName,
        $customerId
    ) {
        $payload = [
            "messaging_product" => "whatsapp",
            "recipient_type"    => "individual",
            "to"                => self::formatMobile($mobile),
            "type"              => "template",
            "template"          => [
                "name"       => "play_rules_link",
                "language"   => [
                    "code" => "en",
                ],
                "components" => [
                    [
                        "type"       => "body",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => $customerName,
                            ],
                            [
                                "type" => "text",
                                "text" => "https://roarandrumble.in/rules.html?customer_id=" . $customerId,
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return self::dispatch($payload, 'Play Rules');
    }

    public static function sendOtp($mobile, $otp)
    {
        $payload = [
            "messaging_product" => "whatsapp",
            "recipient_type"    => "individual",
            "to"                => self::formatMobile($mobile),
            "type"              => "template",
            "template"          => [
                "name"       => "customer_auth",
                "language"   => [
                    "code" => "en",
                ],
                "components" => [
                    [
                        "type"       => "body",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => (string) $otp,
                            ],
                        ],
                    ],
                    [
                        "type"       => "button",
                        "sub_type"   => "url",
                        "index"      => "0",
                        "parameters" => [
                            [
                                "type" => "text",
                                "text" => (string) $otp,
                            ],
                        ],
                    ],
                ],
            ],
        ];

        Log::info('OTP Payload', $payload);

        $response = self::post($payload);

        Log::info('OTP Response', [
            'status' => $response->status(),
            'body'   => $response->body(),
        ]);

        return $response->successful();
    }
}
