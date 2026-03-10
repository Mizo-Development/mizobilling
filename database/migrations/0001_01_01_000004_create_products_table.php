<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 200);
            $table->string('slug', 200)->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('setup_fee', 12, 2)->default(0);
            $table->enum('billing_cycle', ['monthly','quarterly','semi_annually','annually','biennially','triennially','onetime'])->default('monthly');
            $table->string('cpu', 100)->nullable();
            $table->string('ram', 100)->nullable();
            $table->string('disk', 100)->nullable();
            $table->string('bandwidth', 100)->nullable();
            $table->integer('stock')->default(-1);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
