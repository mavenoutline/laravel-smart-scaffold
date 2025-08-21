<?php

namespace MavenOutline\SmartScaffold\Generators;

use MavenOutline\SmartScaffold\Support\Stub;
use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;

class FrontendInertiaGenerator
{
    use InteractsWithFilesystem;

    public function __construct(protected $io, protected bool $force = false, protected bool $dry = false) {}

    public function make(array $ctx): void
    {
        $base = base_path(config('smart-scaffold.paths.inertia')) . '/' . $ctx['model'];
        $index = $base . '/Index.tsx';
        $form  = $base . '/Form.tsx';
        $show  = $base . '/Show.tsx';

        $vars = [
            'route' => $ctx['route'],
            'model' => $ctx['model'],
            'var'   => $ctx['var'],
        ];

        $indexOut = Stub::render('inertia/Index.tsx.stub', $vars);
        $formOut  = Stub::render('inertia/Form.tsx.stub', $vars);
        $showOut  = Stub::render('inertia/Show.tsx.stub', $vars);

        if ($this->dry) {
            $this->io->info("[dry] Inertia pages: $base");
            return;
        }
        $this->putFile($index, $indexOut, $this->force);
        $this->putFile($form, $formOut, $this->force);
        $this->putFile($show, $showOut, $this->force);
        $this->io->info('Inertia pages: ' . $base);
    }
}
