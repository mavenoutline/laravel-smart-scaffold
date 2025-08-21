<?php

namespace MavenOutline\SmartScaffold\Generators;

use Illuminate\Support\Str;
use MavenOutline\SmartScaffold\Support\Stub;
use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;

class ModelGenerator
{
    use InteractsWithFilesystem;

    public function __construct(protected $io, protected bool $force = false, protected bool $dry = false) {}

    public function make(array $ctx): void
    {
        $ns = $ctx['namespace'] . '\\Models';
        $class = $ctx['model'];
        $path = base_path(config('smart-scaffold.paths.models')) . "/{$class}.php";

        $fillable = array_values(array_filter(array_map(fn($c) => $c['name'], $ctx['columns']), function ($c) {
            return !in_array($c, ['id', 'created_at', 'updated_at', 'deleted_at']);
        }));

        $casts = [];
        foreach ($ctx['columns'] as $col) {
            $t = $col['type'];
            if (in_array($t, ['json'])) $casts[$col['name']] = 'array';
            if (in_array($t, ['date', 'datetime', 'datetimetz'])) $casts[$col['name']] = 'datetime';
            if ($t === 'boolean') $casts[$col['name']] = 'boolean';
        }

        $relations = $this->renderRelations($ctx['relationships'], $ctx['namespace']);

        $out = Stub::render('model.stub', [
            'namespace' => $ns,
            'class' => $class,
            'table' => $ctx['table'],
            'fillable' => var_export($fillable, true),
            'casts' => var_export($casts, true),
            'relations' => $relations,
        ]);

        if ($this->dry) {
            $this->io->info("[dry] Model: $path");
            return;
        }
        $this->putFile($path, $out, $this->force);
        $this->io->info("Model: $path");
    }

    protected function renderRelations(array $rels, string $ns): string
    {
        $buf = [];
        foreach ($rels as $r) {
            if ($r['type'] === 'belongsTo') {
                $buf[] = $this->belongsTo($r, $ns);
            } elseif ($r['type'] === 'hasMany') {
                $buf[] = $this->hasMany($r, $ns);
            } elseif ($r['type'] === 'belongsToMany') {
                $buf[] = $this->belongsToMany($r, $ns);
            }
        }
        return implode("\n\n", $buf);
    }

    protected function belongsTo($r, string $ns): string
    {
        $related = Str::studly(Str::singular($r['related_table']));
        $method  = Str::camel(Str::singular($r['related_table']));
        $fk      = $r['fk'] ?? (Str::snake($related) . '_id');
        $owner   = $r['owner_key'] ?? 'id';
        return <<<PHP

    public function {$method}()
    {
        return \$this->belongsTo(\\{$ns}\\Models\\{$related}::class, '{$fk}', '{$owner}');
    }
PHP;
    }

    protected function hasMany($r, string $ns): string
    {
        $related = Str::studly(Str::singular($r['related_table']));
        $method  = Str::camel(Str::plural($r['related_table']));
        $fk      = $r['fk'] ?? (Str::snake($related) . '_id');
        $local   = $r['local_key'] ?? 'id';
        return <<<PHP

    public function {$method}()
    {
        return \$this->hasMany(\\{$ns}\\Models\\{$related}::class, '{$fk}', '{$local}');
    }
PHP;
    }

    protected function belongsToMany($r, string $ns): string
    {
        $related = Str::studly(Str::singular($r['related_table']));
        $method  = Str::camel(Str::plural($r['related_table']));
        $pivot   = $r['pivot_table'];
        return <<<PHP

    public function {$method}()
    {
        return \$this->belongsToMany(\\{$ns}\\Models\\{$related}::class, '{$pivot}');
    }
PHP;
    }
}
