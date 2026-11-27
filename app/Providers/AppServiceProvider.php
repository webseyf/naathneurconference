<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Detect DirectAdmin / cPanel sibling public_html directory for CLI & Queue workers
        if (is_dir(base_path('../public_html'))) {
            $this->app->usePublicPath(base_path('../public_html'));
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share live administrative notification counters with admin views
        View::composer('layouts.admin', function ($view) {
            try {
                $view->with([
                    'adminPendingDelegates' => \App\Models\DelegateRegistration::where('status', 'pending')->count(),
                    'adminPendingMembers' => \App\Models\MembershipApplication::where('status', 'pending')->count(),
                    'adminPendingBookOrders' => \App\Models\BookOrder::where('status', 'Pending Verification')->count(),
                    'adminUnreadInquiries' => \App\Models\ContactInquiry::where('status', 'unread')->count(),
                    'adminPendingPartnerships' => \App\Models\PartnershipInquiry::where('status', 'pending')->count(),
                ]);
            } catch (\Throwable $e) {
                $view->with([
                    'adminPendingDelegates' => 0,
                    'adminPendingMembers' => 0,
                    'adminPendingBookOrders' => 0,
                    'adminUnreadInquiries' => 0,
                    'adminPendingPartnerships' => 0,
                ]);
            }
        });
    }
}
