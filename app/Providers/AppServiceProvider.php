<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination styling
        Paginator::useBootstrapFour();

        // USER SIDE ONLY (frontend navbar)
        View::composer('layouts.app', function ($view) {
            $view->with(
                'parentCategories',
                Category::whereNull('parent_id')
                    ->with('children')
                    ->get()
            );
        });
    }
}
