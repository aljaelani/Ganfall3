<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama pengeluaran (misal: Beli Pomade, Bayar Listrik)
            $table->decimal('amount', 12, 2); // Nominal uang keluar
            $table->date('expense_date'); // Tanggal pengeluaran
            $table->string('category')->nullable(); // Kategori (Operasional, Perlengkapan, dll)
            $table->text('notes')->nullable(); // Catatan tambahan jika ada
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
