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
            // Add pay_role column to track who initiated the payment
            $table->enum('pay_role', ['admin', 'student'])->default('admin')->after('type');

            // Add initiated_by column to store admin/student ID who created the payment
            $table->unsignedBigInteger('initiated_by')->nullable()->after('pay_role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('pay_role');
            $table->dropColumn('initiated_by');
        });
    }
};
