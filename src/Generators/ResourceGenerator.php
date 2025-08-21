<?php

namespace MavenOutline\SmartScaffold\Generators;

use MavenOutline\SmartScaffold\Support\Stub;
use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;

class ResourceGenerator
{
    use InteractsWithFilesystem;

    public function __construct(protected $io, protected bool $force = false, protected bool $dry = false) {}

    public function make(array $ctx): void
    {
        $ns = $ctx['namespace'] . '\\Http\\Resources';
        $model = $ctx['model'];
        $path = base_path(config('smart-scaffold.paths.resources')) . "/{$model}Resource.php";

        $out = Stub::render('resource.stub', [
            'namespace' => $ns,
            'model' => $model,
        ]);

        if ($this->dry) {
            $this->io->info("[dry] Resource: $path");
            return;
        }
        $this->putFile($path, $out, $this->force);
        $this->io->info("Resource: $path");
    }
}
