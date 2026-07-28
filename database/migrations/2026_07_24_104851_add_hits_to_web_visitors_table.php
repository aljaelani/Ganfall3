<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('web_visitors', function (Blueprint $table) {
            $table->unsignedBigInteger('hits')->default(1)->after('visited_date');
            $table->index(['ip_address', 'visited_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('web_visitors', function (Blueprint $table) {
            $table->dropIndex(['ip_address', 'visited_date']);
            $table->dropColumn('hits');
        });
    }
};
