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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id'); // user_id of student
            $table->unsignedBigInteger('booking_request_id'); // ID of the bus booking request
            $table->string('type')->default('online'); // 'online' or 'offline'
            $table->string('status')->default('not_received'); // 'not_received', 'received', 'pending'
            $table->decimal('amount', 8, 2);
            $table->string('razorpay_order_id')->nullable(); //razorpay order ID
            $table->string('razorpay_payment_id')->nullable()->unique(); // razorpay payment ID
            $table->string('razorpay_signature')->nullable(); // Razorpay signature for verification
            $table->dateTime('paid_date')->nullable(); // Date when the payment was made
            $table->text('notes')->nullable(); // Additional notes or comments

            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('booking_request_id')->references('id')->on('bus_booking_requests')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
