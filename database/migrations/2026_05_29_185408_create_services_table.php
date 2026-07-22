<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama layanan, contoh: Haircut, Shaving
            $table->integer('duration'); // Durasi dalam menit, contoh: 30, 45
            $table->decimal('price', 10, 2); // Harga layanan
            $table->text('description')->nullable(); // Deskripsi singkat layanan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
