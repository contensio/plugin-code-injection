<?php

namespace Contensio\Plugins\CodeInjection;

use Contensio\Plugins\CodeInjection\Support\InjectionConfig;
use Contensio\Support\Hook;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CodeInjectionServiceProvider extends ServiceProvider
{
    protected string $ns = 'contensio-code-injection';

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', $this->ns);

        $this->registerRoutes();

        // Settings hub card
        Hook::add('contensio/admin/settings-cards', function (): string {
            return view($this->ns . '::partials.settings-hub-card')->render();
        });

        // Register the three injection hooks.
        // We lazy-read config inside each callback so the DB isn't hit
        // unless that hook point is actually rendered.
        Hook::add('contensio/frontend/head', function (): string {
            return InjectionConfig::get('head');
        });

        Hook::add('contensio/frontend/body-start', function (): string {
            return InjectionConfig::get('body_start');
        });

        Hook::add('contensio/frontend/body-end', function (): string {
            return InjectionConfig::get('body_end');
        });
    }

    private function registerRoutes(): void
    {
        if (! $this->app->routesAreCached()) {
            Route::middleware(['web', 'auth', 'contensio.admin'])
                ->prefix('account/settings')
                ->group(__DIR__ . '/../routes/web.php');
        }
    }
}
