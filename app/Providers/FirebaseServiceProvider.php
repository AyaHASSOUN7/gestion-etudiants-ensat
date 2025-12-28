<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth;

class FirebaseServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Auth::class, function () {
            $credentialsPath = config('firebase.projects.' . config('firebase.default') . '.credentials');
            
            if (!$credentialsPath) {
                throw new \Exception('FIREBASE_CREDENTIALS not configured');
            }

            $fullPath = $this->app->basePath($credentialsPath);

            if (!file_exists($fullPath)) {
                throw new \Exception("Firebase credentials file not found at: {$fullPath}");
            }

            $factory = (new Factory)->withServiceAccount($fullPath);
            
            return $factory->createAuth();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
