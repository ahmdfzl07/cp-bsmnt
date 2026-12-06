<?php

namespace App\Providers;

use App\Models\CompanySetting;
use App\Models\Inquiry;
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
        View::composer('layouts.admin', function ($view): void {
            $unreadCount = Schema::hasTable('inquiries')
                ? Inquiry::where('is_read', false)->count()
                : 0;
            $companyName = Schema::hasTable('company_settings')
                ? CompanySetting::current()->company_name
                : config('app.name');

            $view->with(compact('unreadCount', 'companyName'));
        });
    }
}
