<?php

namespace MavenOutline\SmartScaffold\Generators;

use MavenOutline\SmartScaffold\Support\Stub;
use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;

class ControllerGenerator
{
    use InteractsWithFilesystem;

    public function __construct(
        protected $io,
        protected bool $force = false,
        protected bool $dry = false,
        protected bool $api = false,
        protected string $frontend = 'blade'
    ) {}

    public function make(array $ctx): void
    {
        $ns = $ctx['namespace'] . '\\Http\\Controllers';
        $model = $ctx['model'];
        $var = $ctx['var'];
        $route = $ctx['route'];
        $path = base_path(config('smart-scaffold.paths.controllers')) . "/{$model}Controller.php";

        // Choose stub based on mode
        $stubName = $this->api ? 'controller_api.stub' : ($this->frontend === 'inertia' ? 'controller_inertia.stub' : 'controller.stub');

        $out = Stub::render($stubName, [
            'namespace'   => $ns,
            'model'       => $model,
            'var'         => $var,
            'view_prefix' => $route,
            'route_name'  => $route,
        ]);

        if ($this->dry) {
            $this->io->info("[dry] Controller: $path");
            return;
        }
        $this->putFile($path, $out, $this->force);
        $this->io->info("Controller: $path");
    }
}
