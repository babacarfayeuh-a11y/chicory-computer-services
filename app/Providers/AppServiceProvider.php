<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Models\UserNotification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            $request = request();
            if (! $request->attributes->has('ccs_site_settings')) {
                try {
                    $settings = Cache::remember('ccs_site_settings', 300, fn () => SiteSetting::current());
                } catch (\Throwable) {
                    $settings = new SiteSetting();
                }
                $request->attributes->set('ccs_site_settings', $settings);
            }

            $settings = $request->attributes->get('ccs_site_settings');

            if (! $request->attributes->has('ccs_notifications_loaded')) {
                $unreadCount = 0;
                $recentNotifications = collect();

                if (Auth::check()) {
                    try {
                        $unreadCount = UserNotification::query()
                            ->where('user_id', Auth::id())
                            ->where('is_read', false)
                            ->count();

                        $recentNotifications = UserNotification::query()
                            ->where('user_id', Auth::id())
                            ->latest()
                            ->limit(5)
                            ->get();
                    } catch (\Throwable) {
                        $unreadCount = 0;
                        $recentNotifications = collect();
                    }
                }

                $request->attributes->set('ccs_notifications_loaded', true);
                $request->attributes->set('ccs_unread_count', $unreadCount);
                $request->attributes->set('ccs_recent_notifications', $recentNotifications);
            }

            $view->with([
                'siteSettings' => $settings,
                'unreadNotificationsCount' => $request->attributes->get('ccs_unread_count', 0),
                'headerNotifications' => $request->attributes->get('ccs_recent_notifications', collect()),
            ]);
        });
    }
}
