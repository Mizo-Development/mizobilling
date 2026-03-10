<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('hostname', 255)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('username', 100)->nullable();
            $table->string('password', 255)->nullable();
            $table->enum('status', ['pending','active','suspended','terminated','cancelled'])->default('pending');
            $table->text('suspend_reason')->nullable();
            $table->enum('billing_cycle', ['monthly','quarterly','semi_annually','annually','biennially','triennially','onetime'])->default('monthly');
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('next_due_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
