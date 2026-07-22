<?php

use App\Http\Controllers\DokuCallbackController;
use App\Http\Controllers\PaymentController;
use App\Http\Middleware\CheckUserLocked;
use App\Http\Middleware\TrackVisitors;
use App\Livewire\Customer\Auth\Login;
use App\Livewire\Customer\Auth\Register;
use App\Livewire\Customer\LandingPage;
use App\Models\Booking;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use Midtrans\Config;
use Midtrans\Notification;

/*
|--------------------------------------------------------------------------
| Helper Function untuk Format Nomor WA
|--------------------------------------------------------------------------
*/
if (! function_exists('formatPhoneNumberForFonnte')) {
    function formatPhoneNumberForFonnte($phone)
    {
        return app(WhatsAppService::class)->formatNumber($phone);
    }
}

/*
|--------------------------------------------------------------------------
| TRACK VISITOR AREA (Bungkus Semua Rute Web Customer)
|--------------------------------------------------------------------------
*/
Route::middleware([TrackVisitors::class])->group(function () {

    // 1. PUBLIC AREA
    Route::get('/', LandingPage::class)->name('home');

    // 2. GUEST AREA
    Route::middleware('guest')->group(function () {
        Route::get('/login', Login::class)->name('login');
        Route::get('/register', Register::class)->name('register');
        Volt::route('/forgot-password', 'customer.auth.forgot-password')->name('password.request');
    });

    // 3. CUSTOMER AREA
    Route::middleware(['auth'])->group(function () {

        Volt::route('/booking', 'booking-process')
            ->name('booking')
            ->middleware(CheckUserLocked::class);

        Volt::route('/booking/history', 'customer.booking-history')->name('booking.history');
        Volt::route('/profile', 'edit-profile')->name('profile');

        // 🔥 FITUR UTAMA: HANDLE NOTIFIKASI CASH / BAYAR DI KASIR
        Route::get('/booking/cash-success/{id}', function ($id) {
            // Panggil booking beserta relasi barber dan services agar tidak 'Attempt to read property on null'
            $booking = Booking::with(['barber', 'services'])->find($id);

            if ($booking && $booking->user_id == Auth::id()) {

                // Update status ke database Ganfall
                $booking->update([
                    'payment_status' => 'unpaid',
                    'status' => 'confirmed',
                ]);

                $user = Auth::user();
                // Ambil nomor hp dari kolom 'phone' atau 'phone_number'
                $rawPhone = $user->phone ?? $user->phone_number ?? null;

                if ($user && $rawPhone) {
                    $barberName = $booking->barber?->name ?? 'Sembarang Barber';
                    $servicesText = $booking->services->pluck('name')->implode(', ');

                    // Susun pesan teks WhatsApp
                    $pesanWA = "💈 *GANFALL BARBERSHOP* 💈\n\n".
                               'Halo *'.$user->name."*, Booking Anda berhasil dicatat sistem! 🎉\n\n".
                               "*Detail Jadwal:* \n".
                               'Kode Booking: #'.$booking->id."\n".
                               '💇 Layanan: '.$servicesText."\n".
                               '💈 Barber: '.$barberName."\n".
                               '📅 Tanggal: *'.date('d F Y', strtotime($booking->booking_date))."*\n".
                               '⏰ Jam Kedatangan: *'.date('H:i', strtotime($booking->start_time ?? now()))."* WIB\n".
                               '💵 Total Biaya: Rp '.number_format($booking->total_price, 0, ',', '.')."\n\n".
                               "💳 Metode Pembayaran: *Bayar di Kasir* (Tunai/QRIS).\n".
                               'Harap datang tepat waktu. Level Up Your Look! 💈';

                    app(WhatsAppService::class)->sendMessage($rawPhone, $pesanWA);
                } else {
                    Log::warning('Fonnte gagal mengirim: Nomor telepon user kosong di database.');
                }

                return redirect()->route('booking.history')->with('success', 'Booking berhasil! Notifikasi jadwal telah dikirim ke WhatsApp kamu.');
            }

            return redirect()->route('home')->with('error', 'Akses data booking tidak valid.');
        })->name('booking.cash.success');

        Route::post('/logout', function (Request $request) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/');
        })->name('logout');
    });

});

/*
|--------------------------------------------------------------------------
| DOKU Webhook / Callback Handler
|--------------------------------------------------------------------------
*/
Route::post('/api/doku-callback', [DokuCallbackController::class, 'handle'])->name('doku.callback');
Route::get('/payment/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');

/*
|--------------------------------------------------------------------------
| Midtrans Webhook / Callback Handler (Di luar Tracker agar tidak terhitung visitor)
|--------------------------------------------------------------------------
*/
Route::post('/api/midtrans-callback', function (Request $request) {
    Config::$serverKey = env('MIDTRANS_SERVER_KEY');
    Config::$isProduction = env('MIDTRANS_IS_PRODUCTION');

    try {
        $notification = new Notification;
    } catch (Exception $e) {
        return response()->json(['message' => 'Invalid Notification Data'], 400);
    }

    $transactionStatus = $notification->transaction_status;
    $orderId = $notification->order_id;

    $exploded = explode('-', $orderId);
    $bookingId = $exploded[1] ?? null;
    $booking = Booking::with(['barber', 'services'])->find($bookingId);

    if (! $booking) {
        return response()->json(['message' => 'Booking data tidak ditemukan'], 444);
    }

    if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
        $paymentType = $notification->payment_type ?? 'midtrans';
        $mappedMethod = match ($paymentType) {
            'qris' => 'QRIS (Online)',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'bank_transfer' => 'Transfer Bank (VA)',
            'cstore' => 'Gerai Retail',
            default => 'Payment Gateway ('.ucwords(str_replace('_', ' ', $paymentType)).')',
        };

        $booking->update([
            'payment_status' => 'paid',
            'status' => 'confirmed',
            'payment_method' => $mappedMethod,
        ]);

        $user = User::find($booking->user_id);
        $rawPhone = $user?->phone ?? $user?->phone_number ?? null;

        if ($user && $rawPhone) {
            $barberName = $booking->barber?->name ?? 'Sembarang Barber';
            $servicesText = $booking->services->pluck('name')->implode(', ');

            $pesanWA = "💈 *GANFALL BARBERSHOP* 💈\n\n".
                       'Halo *'.$user->name."*, Pembayaran online Anda sukses diverifikasi! 🎉\n\n".
                       "*Detail Reservasi Terkonfirmasi:*\n".
                       'Kode Booking: #'.$booking->id."\n".
                       '💇 Layanan: '.$servicesText."\n".
                       '💈 Barber: '.$barberName."\n".
                       '📅 Tanggal: *'.date('d F Y', strtotime($booking->booking_date))."*\n".
                       '⏰ Jam Kedatangan: *'.date('H:i', strtotime($booking->start_time))."* WIB\n".
                       '💵 Total: Rp '.number_format($booking->total_price, 0, ',', '.')." (LUNAS via Online Payment)\n\n".
                       'Harap datang tepat waktu. Level Up Your Look! 💈';

            app(WhatsAppService::class)->sendMessage($rawPhone, $pesanWA);
        }

    } elseif ($transactionStatus == 'pending') {
        $booking->update([
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);
    } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
        $booking->update([
            'payment_status' => 'unpaid',
            'status' => 'canceled',
        ]);
    }

    return response()->json(['message' => 'Callback Midtrans berhasil diproses!']);
});

/*
|--------------------------------------------------------------------------
| Localhost Testing Shortcut
|--------------------------------------------------------------------------
*/
Route::get('/force-paid/{id}', function ($id) {
    $booking = Booking::with(['barber', 'services'])->find($id);

    if ($booking) {
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);

        $user = User::find($booking->user_id);
        $rawPhone = $user?->phone ?? $user?->phone_number ?? null;

        if ($user && $rawPhone) {
            $barberName = $booking->barber?->name ?? 'Sembarang Barber';
            $servicesText = $booking->services->pluck('name')->implode(', ');

            $pesanWA = "💈 *GANFALL BARBERSHOP TEST* 💈\n\n".
                       'Halo *'.$user->name."*, ini adalah pesan uji coba sistem otomatis web Ganfall.\n\n".
                       '• Booking ID: #'.$booking->id."\n".
                       '• Barber: '.$barberName."\n".
                       '• Layanan: '.$servicesText."\n".
                       "• Status Transaksi: PAID / CONFIRMED (Bypass Localhost)\n\n".
                       'Jika pesan ini masuk, tandanya integrasi Fonnte Anda sudah 100% SUKSES! 🚀';

            app(WhatsAppService::class)->sendMessage($rawPhone, $pesanWA);
        }

        $formattedTarget = app(WhatsAppService::class)->formatNumber($rawPhone);

        return 'Bypass Berhasil! Target WA Terformat: '.$formattedTarget.". Silakan cek WhatsApp Anda atau buka file 'storage/logs/laravel.log' untuk melihat balasan dari Fonnte.";
    }

    return 'Booking ID #'.$id.' tidak ditemukan.';
});

/*
|--------------------------------------------------------------------------
| Sitemap XML Generation
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', function () {
    $urls = [
        url('/'),
        url('/booking'),
        url('/login'),
        url('/register'),
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    foreach ($urls as $url) {
        $xml .= '<url>';
        $xml .= '<loc>'.htmlspecialchars($url).'</loc>';
        $xml .= '<lastmod>'.date('Y-m-d').'</lastmod>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>'.($url === url('/') ? '1.0' : '0.8').'</priority>';
        $xml .= '</url>';
    }

    $xml .= '</urlset>';

    return response($xml, 200, [
        'Content-Type' => 'application/xml',
    ]);
});
