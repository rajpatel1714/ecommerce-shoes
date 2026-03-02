<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Message;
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
            $chatHasUnreadAdminReply = false;
            if (auth()->check()) {
                $chatHasUnreadAdminReply = Message::query()
                    ->where('sender_type', 'admin')
                    ->where('is_read', false)
                    ->whereHas('conversation', function ($q) {
                        $q->where('user_id', auth()->id());
                    })
                    ->exists();
            }

            $view->with(
                'parentCategories',
                Category::whereNull('parent_id')
                    ->with('children')
                    ->get()
            );
            $view->with('chatHasUnreadAdminReply', $chatHasUnreadAdminReply);
        });
    }
}
