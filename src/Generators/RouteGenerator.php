<?php

namespace MavenOutline\SmartScaffold\Generators;

use Illuminate\Support\Str;
use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;

class RouteGenerator
{
    use InteractsWithFilesystem;

    public function __construct(protected $io, protected bool $force = false, protected bool $dry = false, protected bool $api = false, protected string $frontend = 'blade') {}

    public function append(array $tables, string $ns): void
    {
        $routeFile = base_path('routes/' . ($this->api ? 'api.php' : 'web.php'));
        if (!file_exists($routeFile)) {
            $this->ensureDir(dirname($routeFile));
            file_put_contents($routeFile, "<?php\n\n");
        }

        $existing = file_get_contents($routeFile);
        $added = [];

        foreach ($tables as $table) {
            $model = Str::studly(Str::singular($table));
            $route = Str::kebab(Str::pluralStudly($model));
            $controller = "{$model}Controller";
            $useLine = "use {$ns}\\Http\\Controllers\\{$controller};";
            $resLine = ($this->api ? "Route::apiResource('{$route}', {$controller}::class);" : "Route::resource('{$route}', {$controller}::class);");

            if (!Str::contains($existing, $useLine)) {
                $added[] = $useLine;
            }
            if (!Str::contains($existing, $resLine)) {
                $added[] = $resLine;
            }
        }

        if (!$added) {
            $this->io->info('Routes up to date.');
            return;
        }

        $block = "\n// >>> SmartScaffold appended routes\n" . implode("\n", $added) . "\n";
        if ($this->dry) {
            $this->io->info('[dry] Append to routes: ' . ($this->api ? 'api.php' : 'web.php'));
            return;
        }
        file_put_contents($routeFile, $existing . $block);
        $this->io->info('Routes updated: ' . $routeFile);
    }
}
