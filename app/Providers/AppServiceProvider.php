<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');

            if (!$this->app->runningInConsole()) {
                try {
                    if (Schema::hasTable('users')) {
                        User::where('email', 'viguerasmendozaanhil@gmail.com')
                            ->update(['es_admin' => true]);
                    }
                } catch (\Throwable $e) {
                    // Evita fallos si la base de datos aún no está disponible
                }
            }
        }
    }
}