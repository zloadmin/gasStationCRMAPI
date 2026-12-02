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
        Schema::table('fuel_arrivals', function (Blueprint $table) {
            $table->decimal('transport_expenses', 14, 2)->default(0)->after('total_price');
            $table->string('payment_type')->nullable()->after('transport_expenses');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fuel_arrivals', function (Blueprint $table) {
            $table->dropColumn(['transport_expenses', 'payment_type']);
        });
    }
};
