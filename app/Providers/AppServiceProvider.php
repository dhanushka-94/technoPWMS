<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\CustomBranding;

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
        // Share branding with all views
        View::composer('*', function ($view) {
            $branding = null;
            
            if (auth()->check()) {
                $user = auth()->user();
                
                // Get user's branding or default
                $branding = $user->customBranding;
                
                // If no custom branding, check if super admin and get first branding
                if (!$branding && $user->isSuperAdmin()) {
                    $branding = CustomBranding::first();
                }
            }
            
            // Create default branding object if none exists
            if (!$branding) {
                $branding = new CustomBranding([
                    'company_name' => config('app.name', 'PWMS'),
                    'primary_color' => '#4F46E5',
                    'secondary_color' => '#10B981',
                    'logo_path' => null,
                    'favicon_path' => null,
                ]);
            }
            
            $view->with('appBranding', $branding);
        });
    }
}
