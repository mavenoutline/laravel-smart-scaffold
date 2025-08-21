<?php

namespace MavenOutline\SmartScaffold\Generators;

use MavenOutline\SmartScaffold\Support\Stub;
use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;

class PolicyGenerator
{
    use InteractsWithFilesystem;

    public function __construct(protected $io, protected bool $force = false, protected bool $dry = false) {}

    public function make(array $ctx): void
    {
        $ns = $ctx['namespace'] . '\\Policies';
        $modelNs = $ctx['namespace'] . '\\Models\\' . $ctx['model'];
        $path = base_path(config('smart-scaffold.paths.policies')) . "/{$ctx['model']}Policy.php";

        $out = Stub::render('policy.stub', [
            'namespace' => $ns,
            'modelNs'   => $modelNs,
            'model'     => $ctx['model'],
        ]);

        if ($this->dry) {
            $this->io->info("[dry] Policy: $path");
            return;
        }
        $this->putFile($path, $out, $this->force);
        $this->io->info("Policy: $path");
    }
}
