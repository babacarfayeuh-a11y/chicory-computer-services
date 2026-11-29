<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Models\UserNotification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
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
                    $settings = Schema::hasTable('parametres_site')
                        ? SiteSetting::current()
                        : new SiteSetting();
                } catch (\Throwable) {
                    $settings = new SiteSetting();
                }
                $request->attributes->set('ccs_site_settings', $settings);
            }

            $settings = $request->attributes->get('ccs_site_settings');
            $unreadCount = 0;
            $recentNotifications = collect();

            if (Auth::check()) {
                try {
                    if (Schema::hasTable('notifications_utilisateurs')) {
                        $unreadCount = UserNotification::query()
                            ->where('user_id', Auth::id())
                            ->where('is_read', false)
                            ->count();

                        $recentNotifications = UserNotification::query()
                            ->where('user_id', Auth::id())
                            ->latest()
                            ->limit(5)
                            ->get();
                    }
                } catch (\Throwable) {
                    $unreadCount = 0;
                    $recentNotifications = collect();
                }
            }

            $view->with([
                'siteSettings' => $settings,
                'unreadNotificationsCount' => $unreadCount,
                'headerNotifications' => $recentNotifications,
            ]);
        });
    }
}
