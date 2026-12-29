<?php

namespace App\Providers;

use App\Models\ActivityNotification;
use App\Models\CashierSetting;
use App\Models\RestaurantSetting;
use App\Services\ActivityNotificationService;
use Illuminate\Pagination\Paginator;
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
        date_default_timezone_set(config('app.timezone', 'Asia/Jakarta'));
        \Illuminate\Support\Carbon::setLocale(config('app.locale', 'id'));

        Paginator::defaultView('partials.pagination');
        Paginator::defaultSimpleView('partials.pagination');

        View::composer('owner.*', function ($view) {
            if (!Schema::hasTable('activity_notifications')) {
                $view->with('ownerUnreadNotificationsCount', 0)
                    ->with('ownerRecentNotifications', collect());
                return;
            }

            $owner = auth('owner')->user() ?? auth()->user();

            $unreadQuery = ActivityNotification::forOwner()->where('is_read_owner', false);
            ActivityNotificationService::applyOwnerPreferences($unreadQuery, $owner);

            $recentQuery = ActivityNotification::forOwner()->latest('id')->limit(10);
            ActivityNotificationService::applyOwnerPreferences($recentQuery, $owner);

            $view->with('ownerUnreadNotificationsCount', $unreadQuery->count())
                ->with('ownerRecentNotifications', $recentQuery->get());
        });

        View::composer('kasir.*', function ($view) {
            $kasirUser = auth('kasir')->user() ?? auth()->user();
            $view->with('kasirSettings', CashierSetting::forUser($kasirUser));

            if (!Schema::hasTable('activity_notifications')) {
                $view->with('kasirUnreadNotificationsCount', 0)
                    ->with('kasirRecentNotifications', collect());
                return;
            }

            $unreadCount = ActivityNotification::forKasir()
                ->where('is_read_kasir', false)
                ->count();

            $recent = ActivityNotification::forKasir()
                ->latest('id')
                ->limit(10)
                ->get();

            $view->with('kasirUnreadNotificationsCount', $unreadCount)
                ->with('kasirRecentNotifications', $recent);
        });

        View::composer('customer.*', function ($view) {
            $priceUpdates = Schema::hasTable('activity_notifications')
                ? ActivityNotification::priceUpdates()->latest('id')->limit(10)->get()
                : collect();

            $restaurantSetting = Schema::hasTable('restaurant_settings')
                ? RestaurantSetting::first()
                : null;

            $view->with('customerPriceUpdates', $priceUpdates)
                ->with('restaurantSetting', $restaurantSetting);
        });
    }
}
