<?php

namespace MavenOutline\SmartScaffold\Generators;

use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;
use MavenOutline\SmartScaffold\Support\Stub;

class TestGenerator
{
    use InteractsWithFilesystem;

    public function __construct(protected $io, protected bool $force = false, protected bool $dry = false) {}

    public function make(array $ctx): void
    {
        $path = base_path(config('smart-scaffold.paths.tests')) . "/{$ctx['model']}Test.php";
        $out = Stub::render('test.stub', [
            'model' => $ctx['model'],
            'route' => $ctx['route'],
        ]);

        if ($this->dry) {
            $this->io->info("[dry] Test: $path");
            return;
        }
        $this->putFile($path, $out, $this->force);
        $this->io->info('Test: ' . $path);
    }
}
