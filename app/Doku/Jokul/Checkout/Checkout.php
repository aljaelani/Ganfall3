<?php

namespace Doku\Jokul\Checkout;

use Doku\Boku\Setup\Setup;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Checkout
{
    /**
     * Generate checkout payment URL from DOKU Jokul API.
     *
     * @return object
     *
     * @throws Exception
     */
    public static function generate(array $payload)
    {
        $clientId = Setup::$clientId;
        $secretKey = Setup::$secretKey;
        $environment = strtoupper(Setup::$environment);

        if (empty($clientId) || empty($secretKey)) {
            throw new Exception('DOKU Client ID and Secret Key must be configured before generating payment.');
        }

        $requestId = uniqid('REQ-', true);
        $timestamp = gmdate('Y-m-d\TH:i:s\Z');
        $targetPath = '/checkout/v1/payment';

        // 1. Calculate Digest
        $jsonBody = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $digest = base64_encode(hash('sha256', $jsonBody, true));

        // 2. Prepare String to Sign
        $stringToSign = 'Client-Id:'.$clientId."\n".
                        'Request-Id:'.$requestId."\n".
                        'Request-Timestamp:'.$timestamp."\n".
                        'Request-Target:'.$targetPath."\n".
                        'Digest:'.$digest;

        // 3. Generate HMAC-SHA256 Signature
        $hmac = hash_hmac('sha256', $stringToSign, $secretKey, true);
        $signature = 'HMACSHA256='.base64_encode($hmac);

        // 4. Determine Endpoint URL
        $baseUrl = ($environment === 'PRODUCTION')
            ? 'https://api.doku.com'
            : 'https://api-sandbox.doku.com';
        $url = $baseUrl.$targetPath;

        Log::info('DOKU Request payload:', [
            'url' => $url,
            'client_id' => $clientId,
            'request_id' => $requestId,
            'timestamp' => $timestamp,
        ]);

        // 5. Send Request
        $response = Http::withBody($jsonBody, 'application/json')->withHeaders([
            'Client-Id' => $clientId,
            'Request-Id' => $requestId,
            'Request-Timestamp' => $timestamp,
            'Signature' => $signature,
        ])->timeout(15)->post($url);

        Log::info('DOKU Response status: '.$response->status(), [
            'body' => $response->body(),
        ]);

        if ($response->failed()) {
            throw new Exception('DOKU API request failed with status '.$response->status().': '.$response->body());
        }

        $responseData = json_decode($response->body());

        // DOKU wraps the actual data inside a 'response' key
        $data = $responseData->response ?? $responseData;

        if (! isset($data->payment->url) && ! isset($data->payment->payment_url)) {
            throw new Exception('DOKU Response does not contain a payment URL: '.$response->body());
        }

        // Standardize the response so $data->payment->url works
        if (! isset($data->payment->url)) {
            $data->payment->url = $data->payment->payment_url;
        }

        return $data;
    }
}
