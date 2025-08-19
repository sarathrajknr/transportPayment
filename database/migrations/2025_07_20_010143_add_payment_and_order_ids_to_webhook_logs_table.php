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
        Schema::table('webhook_logs', function (Blueprint $table) {

        $table->unsignedBigInteger('payment_id')->nullable()->after('id');
        $table->foreign('payment_id')->references('id')->on('payments')->onDelete('set null');
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('webhook_logs', function (Blueprint $table) {
            // Drop foreign key first
            $table->dropForeign(['payment_id']);

            // Then drop the column
            $table->dropColumn('payment_id');
        });
    }
};
