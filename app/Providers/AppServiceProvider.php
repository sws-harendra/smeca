<?php

namespace App\Providers;

use App\Models\Director;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.app', function ($view): void {
            $siteSettings = SiteSetting::allMap();
            $footerDirectors = Schema::hasTable('directors')
                ? Director::query()->active()->get()
                : collect();

            $view->with([
                'siteSettings' => $siteSettings,
                'footerDirectors' => $footerDirectors,
            ]);
        });
    }
}
