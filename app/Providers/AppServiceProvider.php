<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            static $site = null;

            if ($site === null) {
                $site = [];
                try {
                    if (Schema::hasTable('settings')) {
                        foreach (\App\Models\Setting::all() as $row) {
                            $site[$row->key] = $row->value;
                        }
                    }
                } catch (\Throwable) {
                    $site = [];
                }
            }

            $view->with('site', new class($site) {
                public function __construct(private array $data) {}

                public function get(string $key, string $default = ''): string
                {
                    return $this->data[$key] ?? $default;
                }
            });
        });
    }
}
