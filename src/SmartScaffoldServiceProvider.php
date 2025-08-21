<?php

namespace MavenOutline\SmartScaffold;

use Illuminate\Support\ServiceProvider;
use MavenOutline\SmartScaffold\Commands\SmartScaffoldCommand;

class SmartScaffoldServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/smart-scaffold.php', 'smart-scaffold');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/smart-scaffold.php' => config_path('smart-scaffold.php'),
        ], 'smart-scaffold-config');

        $this->publishes([
            __DIR__ . '/../stubs' => base_path('resources/smart-scaffold/stubs'),
        ], 'smart-scaffold-stubs');

        if ($this->app->runningInConsole()) {
            $this->commands([
                SmartScaffoldCommand::class,
            ]);
        }
    }
}
