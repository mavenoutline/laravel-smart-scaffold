<?php

namespace MavenOutline\SmartScaffold\Generators;

use MavenOutline\SmartScaffold\Support\Stub;
use MavenOutline\SmartScaffold\Traits\InteractsWithFilesystem;

class RequestGenerator
{
    use InteractsWithFilesystem;

    public function __construct(protected $io, protected bool $force = false, protected bool $dry = false) {}

    public function make(array $ctx): void
    {
        $ns = $ctx['namespace'] . '\\Http\\Requests';
        $model = $ctx['model'];
        $pathBase = base_path(config('smart-scaffold.paths.requests'));
        $storePath = $pathBase . "/Store{$model}Request.php";
        $updatePath = $pathBase . "/Update{$model}Request.php";

        [$storeRules, $updateRules] = $this->rulesFromColumns($ctx);

        $store = Stub::render('request.stub', [
            'namespace' => $ns,
            'class' => "Store{$model}Request",
            'rules' => var_export($storeRules, true),
        ]);
        $update = Stub::render('request.stub', [
            'namespace' => $ns,
            'class' => "Update{$model}Request",
            'rules' => var_export($updateRules, true),
        ]);

        if ($this->dry) {
            $this->io->info("[dry] Requests: $storePath, $updatePath");
            return;
        }
        $this->putFile($storePath, $store, $this->force);
        $this->putFile($updatePath, $update, $this->force);
        $this->io->info("Requests: $storePath, $updatePath");
    }

    protected function rulesFromColumns(array $ctx): array
    {
        $map = config('smart-scaffold.validation_map', []);
        $store = [];
        $update = [];
        $uniqueCols = $ctx['unique'] ?? [];

        foreach ($ctx['columns'] as $c) {
            $name = $c['name'];
            if (in_array($name, ['id', 'created_at', 'updated_at', 'deleted_at'])) continue;

            $nullable = !$c['notnull'];
            $type = $c['type'] ?? 'string';
            $rule = $map[$type] ?? 'string';

            if (strpos($rule, '{{length}}') !== false) {
                $len = $c['length'] ?: 191;
                $rule = str_replace('{{length}}', (string)$len, $rule);
            }
            if (strpos($rule, '{{allowed}}') !== false) {
                $rule = str_replace('{{allowed}}', '', $rule);
            }

            $base = ($nullable ? 'nullable' : 'required') . '|' . $rule;
            $storeRules[$name] = rtrim($base, '|');

            // Unique handling for update: unique:table,column,{{ignoreId}}
            if (in_array($name, $uniqueCols)) {
                $storeRules[$name] .= '|unique:' . $ctx['table'] . ',' . $name;
                $updateRules[$name] = $base . '|unique:' . $ctx['table'] . ',' . $name . ',{{id}}';
            } else {
                $updateRules[$name] = rtrim($base, '|');
            }
        }

        return [$storeRules ?? [], $updateRules ?? []];
    }
}
