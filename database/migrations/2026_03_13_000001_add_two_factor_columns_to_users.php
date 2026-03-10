<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('tfa_secret')->nullable()->after('password');
            $table->boolean('tfa_enabled')->default(false)->after('tfa_secret');
            $table->json('tfa_backup_codes')->nullable()->after('tfa_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['tfa_secret', 'tfa_enabled', 'tfa_backup_codes']);
        });
    }
};
