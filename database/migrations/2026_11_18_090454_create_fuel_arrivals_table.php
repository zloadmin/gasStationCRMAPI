<?php

use App\Enums\PaymentType;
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
        Schema::create('fuel_arrivals', function (Blueprint $table) {
            $table->id();

            $table->dateTime('date');
            $table->foreignId('service_id')->index()->constrained('services');

            $table->decimal('quantity_kg', 12, 3)->comment('Масса, кг');
            $table->decimal('volume_liters', 12, 3)->comment('Объем, л');
            $table->decimal('total_price', 14)->comment('Общая стоимость');

            $table->decimal('price_per_liter', 14)->comment('Цена за литр');
            $table->enum('payment_type', PaymentType::values())->comment('Транспортные расходы');
            $table->decimal('transportation_costs', 14)->comment('Транспортные расходы');

            $table->timestamps();

            $table->index('date');
            $table->index(['service_id', 'date', 'id', 'payment_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuel_arrivals');
    }
};
