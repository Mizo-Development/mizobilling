<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Products: replace 14 pterodactyl_* columns with generic extension fields
        Schema::table('products', function (Blueprint $table) {
            $table->string('extension')->nullable()->after('sort_order');
            $table->json('extension_config')->nullable()->after('extension');

            // Drop old hardcoded pterodactyl columns
            $columns = [
                'pterodactyl_egg_id', 'pterodactyl_nest_id', 'pterodactyl_node_id',
                'pterodactyl_docker_image', 'pterodactyl_startup', 'pterodactyl_environment',
                'pterodactyl_cpu_limit', 'pterodactyl_memory_limit', 'pterodactyl_disk_limit',
                'pterodactyl_io_limit', 'pterodactyl_swap_limit',
                'pterodactyl_database_limit', 'pterodactyl_allocation_limit', 'pterodactyl_backup_limit',
            ];
            foreach ($columns as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        // Services: replace pterodactyl_server_id with generic external_id
        Schema::table('services', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('password');

            if (Schema::hasColumn('services', 'pterodactyl_server_id')) {
                $table->dropColumn('pterodactyl_server_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['extension', 'extension_config']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('external_id');
        });
    }
};
