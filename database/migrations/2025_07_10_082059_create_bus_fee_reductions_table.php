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
        Schema::create('bus_fee_reductions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id'); // user_id of student
            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedBigInteger('booking_request_id'); // ID of the bus booking request
            $table->foreign('booking_request_id')->references('id')->on('bus_booking_requests')->onDelete('cascade');

            $table->decimal('reduction_amount', 8, 2); // Amount reduced from the fee
            $table->string('reason'); // Reason for the fee reduction
            $table->date('reduction_date'); // Date of the fee reduction
            $table->string('status')->default('pending'); // Status of the fee reduction request (e.g., pending, approved, rejected)
            
            $table->unsignedBigInteger('admin_id')->nullable(); // ID of the admin who processed the request
            $table->foreign('admin_id')->references('id')->on('users')->onDelete('set null'); // Admin can be null if not processed yet

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bus_fee_reductions');
    }
};
