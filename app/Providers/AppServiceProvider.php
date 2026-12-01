<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Поза production будь-яке ліниве завантаження зв'язку в циклі
        // кидає LazyLoadingViolationException — N+1 не пройде непоміченим.
        Model::preventLazyLoading(! $this->app->isProduction());
    }
}
