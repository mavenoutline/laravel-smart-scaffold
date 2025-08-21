<?php

namespace MavenOutline\SmartScaffold\Generators;

use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;
use MavenOutline\SmartScaffold\Support\Stub;

class FactoryGenerator
{
    use InteractsWithFilesystem;

    public function __construct(protected $io, protected bool $force = false, protected bool $dry = false) {}

    public function make(array $ctx): void
    {
        $ns = $ctx['namespace'] . '\\Models';
        $model = $ctx['model'];
        $path = base_path(config('smart-scaffold.paths.factories')) . "/{$model}Factory.php";

        $attributes = [];
        foreach ($ctx['columns'] as $col) {
            $name = $col['name'];
            if (in_array($name, ['id', 'created_at', 'updated_at', 'deleted_at'])) continue;
            $type = $col['type'];
            $fake = 'fake()->word()';
            if (in_array($type, ['integer', 'bigint', 'smallint'])) $fake = 'fake()->numberBetween(1, 1000)';
            if (in_array($type, ['decimal', 'float'])) $fake = 'fake()->randomFloat(2, 1, 9999)';
            if ($type === 'boolean') $fake = 'fake()->boolean()';
            if (in_array($type, ['date', 'datetime', 'datetimetz'])) $fake = 'now()';
            if ($type === 'json') $fake = '[]';
            if (str_ends_with($name, '_id')) $fake = 'function(){ return 1; }';

            $attributes[$name] = $fake;
        }

        $body = var_export($attributes, true);
        // tidy fake closures vs strings
        $body = str_replace("'function(){ return 1; }'", 'function(){ return 1; }', $body);
        $body = str_replace("'[]'", '[]', $body);

        $out = Stub::render('factory.stub', [
            'modelNs' => $ns . '\\' . $model,
            'model'   => $model,
            'attributes' => $body,
        ]);

        if ($this->dry) {
            $this->io->info("[dry] Factory: $path");
            return;
        }
        $this->putFile($path, $out, $this->force);
        $this->io->info("Factory: $path");
    }
}
