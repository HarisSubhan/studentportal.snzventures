<?php

namespace Webkul\StudentPortal\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Webkul\StudentPortal\Http\Middleware\EnsureConsent;
use Webkul\StudentPortal\Http\Middleware\EnsureRole;
use Webkul\StudentPortal\Models\PortalUser;

class StudentPortalServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(Router $router)
    {
        $router->aliasMiddleware('role', EnsureRole::class);
        $router->aliasMiddleware('consent', EnsureConsent::class);

        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'portal');
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');

        // Register Blade components
        Blade::component('portal::components.stages', 'stages');

        // Route model binding for PortalUser
        $router->model('user', PortalUser::class);
    }

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
