<?php

namespace App\Http\Controllers;

use Doku\Boku\Setup\Setup;
use Doku\Jokul\Checkout\Checkout;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Handle payment checkout and redirect to DOKU.
     */
    public function checkout(Request $request)
    {
        $invoice = $request->input('invoice');
        $amount = (int) $request->input('amount');
        $name = $request->input('name');
        $email = $request->input('email');

        if (empty($invoice) || empty($amount) || empty($name) || empty($email)) {
            return redirect()->route('booking.history')->with('error', 'Parameter pembayaran tidak lengkap.');
        }

        // Initialize DOKU configuration Setup
        $setup = new Setup;
        $setup->setClientId(config('services.doku.client_id', ''));
        $setup->setSecretKey(config('services.doku.secret_key', ''));
        $setup->setEnvironment(config('services.doku.env', 'SANDBOX'));

        // Map payload to DOKU Request Body structure
        $payload = [
            'order' => [
                'invoice_number' => $invoice,
                'amount' => $amount,
                'callback_url' => route('booking.history'),
            ],
            'payment' => [
                'payment_due_date' => 60,
            ],
            'customer' => [
                'name' => $name,
                'email' => $email,
            ],
        ];

        try {
            // Call DOKU library to generate payment session
            $response = Checkout::generate($payload);

            // Extract payment -> url from the response
            $paymentUrl = $response->payment->url ?? null;

            if (! $paymentUrl) {
                throw new Exception('Payment URL not found in DOKU response.');
            }

            // Redirect the user to that DOKU checkout URL
            return redirect()->away($paymentUrl);
        } catch (Exception $e) {
            Log::error('DOKU Checkout URL generation failed: '.$e->getMessage());

            return redirect()->route('booking.history')->with('error', 'Gagal memproses pembayaran online. Silakan coba beberapa saat lagi.');
        }
    }
}
