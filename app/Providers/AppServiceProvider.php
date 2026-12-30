<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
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
        // Em dev/testes, acessar relação não carregada (N+1) lança exceção. Em produção só segue.
        Model::preventLazyLoading(! $this->app->isProduction());
    }
}
