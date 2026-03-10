<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE services MODIFY COLUMN status ENUM('pending','provisioning','active','suspended','terminated','cancelled','error') DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE services MODIFY COLUMN status ENUM('pending','active','suspended','terminated','cancelled') DEFAULT 'pending'");
    }
};
