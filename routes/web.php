<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; 
use Illuminate\Support\Facades\Log;
use Livewire\Volt\Volt;

use App\Livewire\Customer\LandingPage;
use App\Livewire\Customer\Auth\Login;
use App\Livewire\Customer\Auth\Register;
use App\Models\Booking;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Helper Function untuk Format Nomor WA
|--------------------------------------------------------------------------
*/
if (!function_exists('formatPhoneNumberForFonnte')) {
    function formatPhoneNumberForFonnte($phone) {
        // Hilangkan spasi, tanda plus, strip, dan karakter non-angka lainnya
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Jika diawali '62', langsung kembalikan
        if (strpos($phone, '62') === 0) {
            return $phone;
        }
        
        // Jika diawali angka '0', ubah menjadi '62'
        if (strpos($phone, '0') === 0) {
            return '62' . substr($phone, 1);
        }
        
        // Jika langsung angka '8', tambahkan '62' di depannya
        if (strpos($phone, '8') === 0) {
            return '62' . $phone;
        }
        
        return $phone;
    }
}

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
        ->middleware(\App\Http\Middleware\CheckUserLocked::class);

    Volt::route('/booking/history', 'customer.booking-history')->name('booking.history');
    Volt::route('/profile', 'edit-profile')->name('profile');

    // 🔥 FITUR UTAMA: HANDLE NOTIFIKASI CASH / BAYAR DI KASIR
    Route::get('/booking/cash-success/{id}', function ($id) {
        // Panggil booking beserta relasi barber dan services agar tidak 'Attempt to read property on null'
        $booking = Booking::with(['barber'])->find($id);

        if ($booking && $booking->user_id == Auth::id()) {
            
            // Update status ke database Ganfall
            $booking->update([
                'payment_status' => 'unpaid', 
                'status'         => 'confirmed' 
            ]);

            $user = Auth::user();
            // Ambil nomor hp dari kolom 'phone' atau 'phone_number'
            $rawPhone = $user->phone ?? $user->phone_number ?? null;

            if ($user && $rawPhone) {
                // Konversi nomor ke format standar Fonnte (628xxx)
                $targetWA = formatPhoneNumberForFonnte($rawPhone);

                // Susun pesan teks WhatsApp
                $pesanWA = "💈 GANFALL BARBERSHOP 💈\n\n" .
                           "Halo *" . $user->name . "*, Booking Anda berhasil dicatat sistem! 🎉\n\n" .
                           "*Detail Jadwal Cukur:* \n" .
                           "• Kode Booking: #" . $booking->id . "\n" .
                           "• Tanggal: " . date('d F Y', strtotime($booking->booking_date)) . "\n" .
                           "• Jam Kedatangan: " . date('H:i', strtotime($booking->start_time ?? now())) . " WIB\n" .
                           "• Total Biaya: Rp " . number_format($booking->total_price, 0, ',', '.') . "\n\n" .
                           "Metode Pembayaran: *Bayar di Kasir* (Tunai/QRIS setelah cukur).\n" .
                           "Harap datang 5-10 menit sebelum jadwal ya. Terima kasih! 💈";

                try {
                    // Kirim ke API Fonnte
                    $response = Http::withHeaders([
                        'Authorization' => '', // 👈 Pastikan Token ini Aktif di Fonnte Kamu
                    ])->asForm()->post('https://api.fonnte.com/send', [
                        'target'  => $targetWA,
                        'message' => $pesanWA,
                    ]);
                    
                    // Catat hasil respons Fonnte ke laravel.log untuk pelacakan
                    Log::info('Fonnte Cash Response Terkirim ke ' . $targetWA . ': ' . $response->body());
                } catch (\Exception $e) {
                    Log::error('Fonnte Cash Booking Error: ' . $e->getMessage());
                }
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

/*
|--------------------------------------------------------------------------
| Midtrans Webhook / Callback Handler
|--------------------------------------------------------------------------
*/
Route::post('/api/midtrans-callback', function (Request $request) {
    \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
    \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION');

    try {
        $notification = new \Midtrans\Notification();
    } catch (\Exception $e) {
        return response()->json(['message' => 'Invalid Notification Data'], 400);
    }

    $transactionStatus = $notification->transaction_status;
    $orderId = $notification->order_id; 

    $exploded = explode('-', $orderId);
    $bookingId = $exploded[1] ?? null;
    $booking = Booking::find($bookingId);

    if (!$booking) {
        return response()->json(['message' => 'Booking data tidak ditemukan'], 444);
    }

    if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'confirmed' 
        ]);

        $user = User::find($booking->user_id);
        $rawPhone = $user?->phone ?? $user?->phone_number ?? null;

        if ($user && $rawPhone) {
            $targetWA = formatPhoneNumberForFonnte($rawPhone);

            $pesanWA = "💈 GANFALL BARBERSHOP 💈\n\n" .
                       "Halo *" . $user->name . "*, Pembayaran online Anda sukses diverifikasi! 🎉\n\n" .
                       "*Detail Reservasi Terkonfirmasi:*\n" .
                       "• Kode Booking: #" . $booking->id . "\n" .
                       "• Tanggal: " . date('d F Y', strtotime($booking->booking_date)) . "\n" .
                       "• Jam: Pukul " . date('H:i', strtotime($booking->start_time)) . " WIB\n" .
                       "• Total: Rp " . number_format($booking->total_price, 0, ',', '.') . " (LUNAS via Online Payment)\n\n" .
                       "Harap datang tepat waktu. Level Up Your Look! 💈";

            try {
                $response = Http::withHeaders([
                    'Authorization' => '', 
                ])->asForm()->post('https://api.fonnte.com/send', [
                    'target'  => $targetWA,
                    'message' => $pesanWA,
                ]);
                Log::info('Fonnte Midtrans Response ke ' . $targetWA . ': ' . $response->body());
            } catch (\Exception $e) {
                Log::error('Fonnte Callback Error: ' . $e->getMessage());
            }
        }

    } elseif ($transactionStatus == 'pending') {
        $booking->update([
            'payment_status' => 'unpaid',
            'status' => 'pending'
        ]);
    } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
        $booking->update([
            'payment_status' => 'unpaid',
            'status' => 'canceled'
        ]);
    }

    return response()->json(['message' => 'Callback Midtrans berhasil diproses!']);
});

/*
|--------------------------------------------------------------------------
| Localhost Testing Shortcut (Bisa Di-hit langsung di browser untuk tes)
|--------------------------------------------------------------------------
*/
Route::get('/force-paid/{id}', function ($id) {
    $booking = Booking::find($id);
    
    if ($booking) {
        $booking->update([
            'payment_status' => 'paid',
            'status'         => 'confirmed'
        ]);

        $user = User::find($booking->user_id);
        $rawPhone = $user?->phone ?? $user?->phone_number ?? null;

        if ($user && $rawPhone) {
            $targetWA = formatPhoneNumberForFonnte($rawPhone);

            $pesanWA = "💈 GANFALL BARBERSHOP TEST 💈\n\n" .
                       "Halo *" . $user->name . "*, ini adalah pesan uji coba sistem otomatis web Ganfall.\n\n" .
                       "• Booking ID: #" . $booking->id . "\n" .
                       "• Status Transaksi: PAID / CONFIRMED (Bypass Localhost)\n\n" .
                       "Jika pesan ini masuk, tandanya integrasi Fonnte Anda sudah 100% SUKSES! 🚀";

            try {
                $response = Http::withHeaders([
                    'Authorization' => 'StQXcyYgbvimKo67bJzL', 
                ])->asForm()->post('https://api.fonnte.com/send', [
                    'target'  => $targetWA,
                    'message' => $pesanWA,
                ]);
                
                Log::info('Fonnte Localhost Test Response ke ' . $targetWA . ': ' . $response->body());
            } catch (\Exception $e) {
                Log::error('Fonnte Force Paid Error: ' . $e->getMessage());
            }
        }
        
        return "Bypass Berhasil! Target WA Terformat: " . $targetWA . ". Silakan cek WhatsApp Anda atau buka file 'storage/logs/laravel.log' untuk melihat balasan dari Fonnte.";
    }
    
    return "Booking ID #" . $id . " tidak ditemukan.";
});