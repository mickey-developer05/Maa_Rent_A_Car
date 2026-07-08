<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        generateSystemConfig();

        Paginator::useBootstrap();

        if (! defined('APP')) {
            define('APP', 'layouts.app');
        }

        if (! defined('ADMIN')) {
            define('ADMIN', 'layouts.admin');
        }

        if (! defined('CUSTOMER')) {
            define('CUSTOMER', 'layouts.customer');
        }

        if (! defined('WEBSITE')) {
            define('WEBSITE', 'layouts.website');
        }

        // default timezone
        date_default_timezone_set('Asia/Dhaka');

        View::addNamespace('admin', resource_path('views/admin/'));
        View::addNamespace('customer', resource_path('views/customer/'));
        View::addNamespace('website', resource_path('views/website/'));
    }
}