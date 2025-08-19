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
        Schema::table('bus_booking_requests', function (Blueprint $table) {
            $table->decimal('paid_fee', 8, 2)->default(0.00)->after('fee'); // amount paid by student/admin
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bus_booking_requests', function (Blueprint $table) {
            $table->dropColumn('paid_fee'); // remove the paid_fee column
        });
    }
};
