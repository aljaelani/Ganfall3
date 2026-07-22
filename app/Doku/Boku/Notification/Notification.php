<?php

namespace Doku\Boku\Notification;

use Illuminate\Support\Facades\Log;

class Notification
{
    /**
     * Verify the signature of incoming DOKU webhook notification.
     */
    public static function verifySignature(string $rawPayload, array $headers, string $secretKey): bool
    {
        // Helper to retrieve headers case-insensitively
        $getHeader = function (string $key) use ($headers): string {
            foreach ($headers as $hKey => $hVal) {
                if (strtolower($hKey) === strtolower($key)) {
                    return is_array($hVal) ? (string) ($hVal[0] ?? '') : (string) $hVal;
                }
            }

            return '';
        };

        $clientId = $getHeader('Client-Id');
        $requestId = $getHeader('Request-Id');
        $timestamp = $getHeader('Request-Timestamp');
        $incomingSignature = $getHeader('Signature');

        // Dynamically get the request target path (e.g. /api/doku-callback)
        $requestTarget = $_SERVER['REQUEST_URI'] ?? '/api/doku-callback';
        // Ensure request target matches DOKU webhook structure (e.g. starts with /)
        if (! str_starts_with($requestTarget, '/')) {
            $requestTarget = '/'.$requestTarget;
        }

        // 1. Calculate digest of raw payload
        $digest = base64_encode(hash('sha256', $rawPayload, true));

        // 2. Construct signature component
        $stringToSign = 'Client-Id:'.$clientId."\n".
                        'Request-Id:'.$requestId."\n".
                        'Request-Timestamp:'.$timestamp."\n".
                        'Request-Target:'.$requestTarget."\n".
                        'Digest:'.$digest;

        // 3. Compute expected signature
        $hmac = hash_hmac('sha256', $stringToSign, $secretKey, true);
        $expectedSignature = 'HMACSHA256='.base64_encode($hmac);

        $isValid = hash_equals(strtolower($incomingSignature), strtolower($expectedSignature));

        if (! $isValid) {
            Log::warning('DOKU signature validation failed:', [
                'incoming' => $incomingSignature,
                'expected' => $expectedSignature,
                'stringToSign' => $stringToSign,
                'requestTarget' => $requestTarget,
            ]);
        }

        return $isValid;
    }
}
