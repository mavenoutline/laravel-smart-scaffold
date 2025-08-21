<?php

namespace MavenOutline\SmartScaffold\Commands;

use Illuminate\Console\Command;
use MavenOutline\SmartScaffold\Support\SchemaAnalyzer;
use MavenOutline\SmartScaffold\Support\NameGuesser;
use MavenOutline\SmartScaffold\Generators\{
    ModelGenerator,
    ControllerGenerator,
    RequestGenerator,
    ResourceGenerator,
    PolicyGenerator,
    FactoryGenerator,
    SeederGenerator,
    RouteGenerator,
    FrontendBladeGenerator,
    FrontendInertiaGenerator,
    TestGenerator
};

class SmartScaffoldCommand extends Command
{
    protected $signature = 'make:smart-scaffold
        {--tables= : Comma-separated tables to include}
        {--except= : Comma-separated tables to exclude}
        {--frontend=blade : blade|inertia|none}
        {--api : Generate API routes/controllers}
        {--policy : Generate Policies}
        {--factory : Generate Factories}
        {--seeder : Generate Seeders}
        {--tests : Generate tests}
        {--namespace= : Override base namespace (default: config)}
        {--force : Overwrite files}
        {--dry : Dry run (show only)}
    ';

    protected $description = 'DB-first generator for models, controllers, requests, resources, routes, and optional frontend.';

    public function handle(): int
    {
        $only   = $this->optionCsv('tables');
        $except = $this->optionCsv('except');
        $force  = (bool) $this->option('force');
        $dry    = (bool) $this->option('dry');
        $frontend = $this->option('frontend') ?: 'blade';
        $api = (bool) $this->option('api');
        $ns = $this->option('namespace') ?: config('smart-scaffold.namespace', 'App');

        $an = new SchemaAnalyzer();
        $tables = $an->tables($only, $except);

        if (empty($tables)) {
            $this->warn('No tables found.');
            return self::INVALID;
        }

        foreach ($tables as $table) {
            $this->line("\n<info>>>> Table:</info> {$table}");

            $model = NameGuesser::classFromTable($table);
            $context = [
                'table' => $table,
                'model' => $model,
                'var'   => NameGuesser::varFromTable($table),
                'route' => NameGuesser::routeFromTable($table),
                'namespace' => $ns,
                'columns' => $an->columns($table),
                'unique'  => $an->uniqueColumns($table),
                'relationships' => $an->relationships($table),
            ];

            (new ModelGenerator($this, $force, $dry))->make($context);
            (new RequestGenerator($this, $force, $dry))->make($context);
            (new ResourceGenerator($this, $force, $dry))->make($context);
            (new ControllerGenerator($this, $force, $dry, $api, $frontend))->make($context);

            if ($this->option('policy')) (new PolicyGenerator($this, $force, $dry))->make($context);
            if ($this->option('factory')) (new FactoryGenerator($this, $force, $dry))->make($context);
            if ($this->option('seeder')) (new SeederGenerator($this, $force, $dry))->make($context);
            if ($this->option('tests')) (new TestGenerator($this, $force, $dry))->make($context);

            if ($frontend === 'blade') {
                (new FrontendBladeGenerator($this, $force, $dry))->make($context);
            } elseif ($frontend === 'inertia') {
                (new FrontendInertiaGenerator($this, $force, $dry))->make($context);
            }
        }

        (new RouteGenerator($this, $force, $dry, $api, $frontend))->append($tables, $ns);

        $this->info("\n✔ Smart scaffold complete");
        return self::SUCCESS;
    }

    protected function optionCsv(?string $key): ?array
    {
        $v = $this->option($key);
        if (!$v) return null;
        return array_values(array_filter(array_map('trim', explode(',', $v))));
    }
}
