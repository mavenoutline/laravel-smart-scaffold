<?php

namespace MavenOutline\SmartScaffold\Generators;

use Illuminate\Support\Str;
use MavenOutline\SmartScaffold\Support\Stub;
use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;

class FrontendBladeGenerator
{
    use InteractsWithFilesystem;

    public function __construct(protected $io, protected bool $force = false, protected bool $dry = false) {}

    public function make(array $ctx): void
    {
        $base = base_path(config('smart-scaffold.paths.views')) . '/' . $ctx['route'];
        $index = $base . '/index.blade.php';
        $form  = $base . '/form.blade.php';
        $show  = $base . '/show.blade.php';

        // ensure a minimal layout if missing
        $layoutPath = base_path(config('smart-scaffold.paths.views')) . '/layouts/app.blade.php';
        if (!file_exists($layoutPath) && !$this->dry) {
            $this->ensureDir(dirname($layoutPath));
            file_put_contents($layoutPath, '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body><div class="py-4">@yield("content")</div></body></html>');
        }

        $vars = [
            'route' => $ctx['route'],
            'model' => $ctx['model'],
            'var'   => $ctx['var'],
            'namespace' => $ctx['namespace'],
        ];

        $indexOut = Stub::render('blade/index.stub', $vars);
        $formOut  = Stub::render('blade/form.stub', $vars);
        $showOut  = Stub::render('blade/show.stub', $vars);

        if ($this->dry) {
            $this->io->info("[dry] Blade views: $base");
            return;
        }
        $this->putFile($index, $indexOut, $this->force);
        $this->putFile($form, $formOut, $this->force);
        $this->putFile($show, $showOut, $this->force);
        $this->io->info('Blade views: ' . $base);
    }
}
