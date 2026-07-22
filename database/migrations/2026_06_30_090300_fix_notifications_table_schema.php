<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('notifications', 'booking_id')) {
            return;
        }

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn('booking_id');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('notifications', 'booking_id')) {
            return;
        }

        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('booking_id')->nullable()->after('id');
        });
    }
};
