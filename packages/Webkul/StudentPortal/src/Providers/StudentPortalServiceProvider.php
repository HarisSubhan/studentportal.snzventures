<?php

namespace Webkul\StudentPortal\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class StudentPortalServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @param  \Illuminate\Routing\Router  $router
     * @return void
     */
    public function boot(Router $router)
    {
        $router->aliasMiddleware('role', \Webkul\StudentPortal\Http\Middleware\EnsureRole::class);
        $router->aliasMiddleware('consent', \Webkul\StudentPortal\Http\Middleware\EnsureConsent::class);

        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'portal');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');

        // Register Blade components
        Blade::component('portal::components.stages', 'stages');

        // Route model binding for PortalUser
        $router->model('user', \Webkul\StudentPortal\Models\PortalUser::class);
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
