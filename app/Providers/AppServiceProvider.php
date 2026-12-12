<?php

namespace App\Providers;

use App\Models\Fee;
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
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();

            $unpaid = ($user && $user->isAdmin())
                ? Fee::forMonth(now()->format('Y-m'))->unpaid()->count()
                : 0;

            $view->with('navUnpaid', $unpaid);
        });
    }
}
