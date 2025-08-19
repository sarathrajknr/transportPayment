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
        Schema::table('payments', function (Blueprint $table) {
        $table->dropForeign(['booking_request_id']);
        $table->unsignedBigInteger('booking_request_id')->nullable()->change();
        $table->foreign('booking_request_id')->references('id')->on('bus_booking_requests')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
        $table->dropForeign(['booking_request_id']);
        $table->unsignedBigInteger('booking_request_id')->nullable(false)->change();
        $table->foreign('booking_request_id')->references('id')->on('bus_booking_requests')->onDelete('cascade');
    });
    }
};
