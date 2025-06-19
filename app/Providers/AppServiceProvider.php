<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\URL;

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
        Schema::defaultStringLength(191); // ป้องกัน error index key length

        Relation::morphMap([
            'intern' => \App\Models\Intern::class,
            'hr'     => \App\Models\HrAccount::class,
        ]);

        if (env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }
    }
}
