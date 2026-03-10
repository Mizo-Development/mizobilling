<?php

return [
    'url' => env('PTERODACTYL_URL', ''),
    'api_key' => env('PTERODACTYL_API_KEY', ''),
    'enabled' => env('PTERODACTYL_ENABLED', false),

    // Default server creation settings
    'default_allocation_limit' => env('PTERODACTYL_DEFAULT_ALLOC_LIMIT', 1),
    'default_database_limit' => env('PTERODACTYL_DEFAULT_DB_LIMIT', 1),
    'default_backup_limit' => env('PTERODACTYL_DEFAULT_BACKUP_LIMIT', 1),
];
