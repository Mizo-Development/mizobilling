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
            $table->string('order_number', 30)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->enum('billing_cycle', ['monthly','quarterly','semi_annually','annually','biennially','triennially','onetime'])->default('monthly');
            $table->decimal('amount', 12, 2)->default(0);
            $table->decimal('setup_fee', 12, 2)->default(0);
            $table->enum('status', ['pending','active','cancelled','fraud'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
