<?php

namespace App\Providers;

use App\Models\Courses;
use App\Models\User;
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
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        // $ollUser = User::where("type", "!=", "1")->get();
        // View::share('user', 'ollUser');
        // view::composer('dashboard.user.index', function ($view) {
        //     $view->with('user', 'ollUser');
        // });
    }
}
