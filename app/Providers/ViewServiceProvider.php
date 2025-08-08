<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Settings;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::composer('*', function ($view) {
            try {
                $settings = Settings::first();
                if (!$settings) {
                    $settings = new Settings([
                        'site_name' => 'Meu Site',
                        'site_logo' => null
                    ]);
                }
                $view->with('settings', $settings);
            } catch (\Exception $e) {
                // Fallback se houver erro
                $settings = new Settings([
                    'site_name' => 'Meu Site',
                    'site_logo' => null
                ]);
                $view->with('settings', $settings);
            }
        });
    }
}