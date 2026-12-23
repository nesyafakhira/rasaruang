<?php

namespace App\Providers;

use App\View\Composers\RrDataComposer;
use Illuminate\Pagination\Paginator;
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
        Schema::defaultStringLength(191); // aman untuk MySQL lama
        Paginator::useBootstrapFive();
        View::composer('layouts.app', RrDataComposer::class);
    }
}
