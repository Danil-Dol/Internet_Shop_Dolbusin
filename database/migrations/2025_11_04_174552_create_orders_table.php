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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('customer_name');
            $table->text('address');
            $table->enum('payment_method', ['МИР', 'VISA', 'MASTERCARD']);
            $table->string('delivery_method');
            $table->decimal('delivery_cost', 8, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->string('promo_code')->nullable();
            $table->enum('status', ['Новая', 'В работе', 'Отменена'])->default('Новая');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
