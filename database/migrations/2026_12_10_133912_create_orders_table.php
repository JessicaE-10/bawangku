<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            $table->id();

            $table->string('order_number', 50)->unique();

            $table->string('customer_name', 150);

            $table->string('phone', 25);

            $table->text('address')->nullable();

            $table->enum('shipping_method', [
                'courier',
                'pickup',
            ]);

            $table->decimal('shipping_cost', 12, 2)
                ->default(0);

            $table->decimal('total_price', 16, 2)
                ->default(0);

            $table->enum('status', [
                'pending',
                'processing',
                'shipped',
                'completed',
                'cancelled',
            ])->default('pending');

            $table->text('notes')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};