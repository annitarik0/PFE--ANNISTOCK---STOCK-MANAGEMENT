<?php

namespace App\Providers;

use App\Models\Notification;
use App\Models\Product;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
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
        Builder::macro('whereNotLike', function ($column, $value) {
            return $this->whereRaw("$column NOT LIKE ?", [$value]);
        });

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('vendor.pagination.midnight');

        // Data for the app shell: low-stock badge and the admin activity feed.
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $isAdmin = $user?->isAdmin() ?? false;

            $view->with([
                'shellLowStock' => Product::lowStock()->count() + Product::outOfStock()->count(),
                'shellUnread' => $isAdmin ? Notification::where('is_read', false)->count() : 0,
                'shellNotifications' => $isAdmin ? Notification::latest('id')->take(6)->get() : collect(),
            ]);
        });
    }
}
