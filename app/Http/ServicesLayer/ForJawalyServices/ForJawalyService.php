<?php

namespace App\Http\ServicesLayer\ForJawalyServices;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ForJawalyService
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $apiSecret;
    protected string $sender;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.forjawaly.base_url', 'https://api-sms.4jawaly.com/api/v1/');
        $this->apiKey = (string) config('services.forjawaly.key', '');
        $this->apiSecret = (string) config('services.forjawaly.secret', '');
        $this->sender = (string) config('services.forjawaly.sender', 'TechPack');
    }

    public function sendSMS($phone, string $code): array
    {
        $traceId = (string) Str::uuid();
        $phone = (string) $phone;
        $message = '???? ??? ?? ????? ??????? ????? ??? ???????: ' . $code;

        Log::info('OTP SMS step: preparing request', [
            'trace_id' => $traceId,
            'phone' => $phone,
            'sender' => $this->sender,
            'base_url' => $this->baseUrl,
            'message_length' => mb_strlen($message),
        ]);

        if ($this->apiKey === '' || $this->apiSecret === '' || $this->sender === '') {
            Log::error('OTP SMS step: missing ForJawaly config', [
                'trace_id' => $traceId,
                'has_key' => $this->apiKey !== '',
                'has_secret' => $this->apiSecret !== '',
                'has_sender' => $this->sender !== '',
            ]);

            return [
                'ok' => false,
                'status' => 500,
                'code' => 500,
                'message' => 'ForJawaly configuration is missing.',
                'trace_id' => $traceId,
            ];
        }

        $payload = [
            'messages' => [[
                'text' => $message,
                'numbers' => [$phone],
                'sender' => $this->sender,
            ]],
        ];

        try {
            $response = Http::timeout(25)
                ->acceptJson()
                ->asJson()
                ->baseUrl($this->baseUrl)
                ->withBasicAuth($this->apiKey, $this->apiSecret)
                ->post('account/area/sms/send', $payload);

            $json = $response->json();
            $apiCode = (int) ($json['code'] ?? 0);
            $ok = $response->successful() && ($apiCode === 200 || (bool) ($json['success'] ?? false));

            Log::info('OTP SMS step: provider response', [
                'trace_id' => $traceId,
                'http_status' => $response->status(),
                'api_code' => $apiCode,
                'ok' => $ok,
                'response' => $json,
            ]);

            return [
                'ok' => $ok,
                'status' => $response->status(),
                'code' => $apiCode ?: ($ok ? 200 : $response->status()),
                'response' => $json,
                'trace_id' => $traceId,
            ];
        } catch (\Throwable $e) {
            Log::error('OTP SMS step: exception while sending', [
                'trace_id' => $traceId,
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'status' => 500,
                'code' => 500,
                'message' => $e->getMessage(),
                'trace_id' => $traceId,
            ];
        }
    }
}
