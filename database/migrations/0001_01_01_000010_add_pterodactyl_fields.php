<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('pterodactyl_egg_id')->nullable()->after('sort_order');
            $table->unsignedInteger('pterodactyl_nest_id')->nullable()->after('pterodactyl_egg_id');
            $table->unsignedInteger('pterodactyl_node_id')->nullable()->after('pterodactyl_nest_id');
            $table->string('pterodactyl_docker_image')->nullable()->after('pterodactyl_node_id');
            $table->text('pterodactyl_startup')->nullable()->after('pterodactyl_docker_image');
            $table->json('pterodactyl_environment')->nullable()->after('pterodactyl_startup');
            $table->unsignedInteger('pterodactyl_cpu_limit')->default(0)->after('pterodactyl_environment');
            $table->unsignedInteger('pterodactyl_memory_limit')->default(0)->after('pterodactyl_cpu_limit');
            $table->unsignedInteger('pterodactyl_disk_limit')->default(0)->after('pterodactyl_memory_limit');
            $table->unsignedInteger('pterodactyl_io_limit')->default(500)->after('pterodactyl_disk_limit');
            $table->unsignedInteger('pterodactyl_swap_limit')->default(0)->after('pterodactyl_io_limit');
            $table->unsignedInteger('pterodactyl_database_limit')->default(1)->after('pterodactyl_swap_limit');
            $table->unsignedInteger('pterodactyl_allocation_limit')->default(1)->after('pterodactyl_database_limit');
            $table->unsignedInteger('pterodactyl_backup_limit')->default(1)->after('pterodactyl_allocation_limit');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->unsignedInteger('pterodactyl_server_id')->nullable()->after('suspend_reason');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'pterodactyl_egg_id', 'pterodactyl_nest_id', 'pterodactyl_node_id',
                'pterodactyl_docker_image', 'pterodactyl_startup', 'pterodactyl_environment',
                'pterodactyl_cpu_limit', 'pterodactyl_memory_limit', 'pterodactyl_disk_limit',
                'pterodactyl_io_limit', 'pterodactyl_swap_limit',
                'pterodactyl_database_limit', 'pterodactyl_allocation_limit', 'pterodactyl_backup_limit',
            ]);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('pterodactyl_server_id');
        });
    }
};
