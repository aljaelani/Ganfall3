<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            
            // Menghubungkan ke customer (tabel users)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Nama customer secara manual (dibutuhkan oleh file booking-process kamu)
            $table->string('customer_name_manual')->nullable();
            
            // Menghubungkan ke kapster (tabel barbers)
            $table->foreignId('barber_id')->constrained('barbers')->onDelete('cascade');
            
            $table->date('booking_date'); // Tanggal booking
            $table->time('start_time');   // Jam mulai booking
            $table->decimal('total_price', 10, 2)->default(0); // Total biaya
            
            // Status reservasi utama
            $table->string('status')->default('pending');
            
            // Status Pembayaran (dibutuhkan: 'unpaid', 'paid', dll)
            // $table->string('payment_status')->default('unpaid');
            
            // Tipe Booking (dibutuhkan: 'online', 'walk-in', dll)
            // $table->string('type')->default('online');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};