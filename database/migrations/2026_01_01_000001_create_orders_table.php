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
            $table->string('order_number', 40)->unique();
            $table->string('customer_ref', 100);        // customer name or table number
            $table->dateTime('ordered_at')->index();
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->enum('status', ['placed', 'preparing', 'served', 'cancelled'])->default('placed')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
