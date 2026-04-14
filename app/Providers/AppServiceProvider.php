<?php

namespace App\Providers;



use Illuminate\Support\ServiceProvider;
// At the top of the file, make sure these are imported:
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Request;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }



    public function boot(): void
    {
        // Add this "Dynamic URL" logic:
        if (!app()->runningInConsole()) {
            URL::forceRootUrl(Request::root());
        }
        
        // ... any other existing code ...
    }
}
