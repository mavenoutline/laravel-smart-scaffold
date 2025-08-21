<?php

namespace MavenOutline\SmartScaffold\Generators;

use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;
use MavenOutline\SmartScaffold\Support\Stub;

class SeederGenerator
{
    use InteractsWithFilesystem;

    public function __construct(protected $io, protected bool $force = false, protected bool $dry = false) {}

    public function make(array $ctx): void
    {
        $path = base_path(config('smart-scaffold.paths.seeders')) . "/{$ctx['model']}Seeder.php";

        $out = Stub::render('seeder.stub', [
            'model' => $ctx['model'],
            'modelNs' => $ctx['namespace'] . '\\Models\\' . $ctx['model'],
        ]);

        if ($this->dry) {
            $this->io->info("[dry] Seeder: $path");
            return;
        }
        $this->putFile($path, $out, $this->force);
        $this->io->info("Seeder: $path");
    }
}
