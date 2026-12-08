<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class MailConfigServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        try {
            if (! Schema::hasTable('settings')) {
                return;
            }

            $host = Setting::get('smtp_host');

            if (! $host) {
                return;
            }

            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.transport' => 'smtp',
                'mail.mailers.smtp.host' => $host,
                'mail.mailers.smtp.port' => (int) (Setting::get('smtp_port') ?: 587),
                'mail.mailers.smtp.encryption' => Setting::get('smtp_encryption') ?: 'tls',
                'mail.mailers.smtp.username' => Setting::get('smtp_username'),
                'mail.mailers.smtp.password' => Setting::get('smtp_password'),
                'mail.mailers.smtp.timeout' => null,
                'mail.from.address' => Setting::get('smtp_from_address') ?: Setting::get('contact_email', 'hello@example.com'),
                'mail.from.name' => Setting::get('smtp_from_name') ?: Setting::get('site_name', 'Foundation'),
            ]);
        } catch (\Throwable) {
            // Database not ready yet (migrating, seeding) — fall back to .env mail config.
        }
    }
}
