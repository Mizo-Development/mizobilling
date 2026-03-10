<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;

class MailConfigServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Skip during migrations/console commands where the DB may not be ready
        try {
            $driver = Setting::get('mail.driver');
        } catch (\Exception) {
            return;
        }

        if ($driver === null) {
            return;
        }

        config([
            'mail.default' => $driver,
            'mail.mailers.smtp.host' => Setting::get('mail.host', config('mail.mailers.smtp.host')),
            'mail.mailers.smtp.port' => (int) Setting::get('mail.port', config('mail.mailers.smtp.port')),
            'mail.mailers.smtp.username' => Setting::get('mail.username', config('mail.mailers.smtp.username')),
            'mail.mailers.smtp.password' => Setting::get('mail.password', config('mail.mailers.smtp.password')),
            'mail.mailers.smtp.encryption' => Setting::get('mail.encryption', 'tls') ?: null,
            'mail.from.address' => Setting::get('mail.from_address', config('mail.from.address')),
            'mail.from.name' => Setting::get('mail.from_name', config('mail.from.name')),
        ]);
    }
}
