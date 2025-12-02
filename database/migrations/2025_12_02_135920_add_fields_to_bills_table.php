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
        Schema::table('bills', function (Blueprint $table) {
            $table->date('due_date')->nullable()->after('total_amount');
            $table->date('payment_date')->nullable()->after('payment_gateaway');
            $table->text('description')->nullable()->after('bill_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn(['due_date', 'payment_date', 'description']);
        });
    }
};
