<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Mengubah user_id menjadi nullable agar pelanggan walk-in tidak wajib punya akun
            $table->foreignId('user_id')->nullable()->change();
            
            // Menambahkan kolom nama manual untuk walk-in
            // $table->string('customer_name_manual')->nullable()->after('user_id');
            
            // Menambahkan kolom tipe order
            $table->enum('type', ['walk in', 'booking web'])->default('booking web')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
            $table->dropColumn(['customer_name_manual', 'type']);
        });
    }
};