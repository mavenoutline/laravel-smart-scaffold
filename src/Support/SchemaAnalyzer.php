<?php

namespace MavenOutline\SmartScaffold\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SchemaAnalyzer
{
    public function tables(?array $only = null, ?array $except = null): array
    {
        $schema = DB::connection()->getDoctrineSchemaManager();
        $all = array_values(array_filter($schema->listTableNames(), fn($t) => !Str::startsWith($t, ['migrations'])));
        if ($only)   $all = array_values(array_intersect($all, $only));
        if ($except) $all = array_values(array_diff($all, $except));
        sort($all);
        return $all;
    }

    public function columns(string $table): array
    {
        $schema = DB::connection()->getDoctrineSchemaManager();
        $cols = $schema->listTableColumns($table);
        return array_map(function ($col) {
            return [
                'name' => $col->getName(),
                'type' => $col->getType()->getName(),
                'length' => $col->getLength(),
                'notnull' => $col->getNotnull(),
                'default' => $col->getDefault(),
                'autoincrement' => $col->getAutoincrement(),
                'unsigned' => method_exists($col, 'getUnsigned') ? $col->getUnsigned() : false,
            ];
        }, $cols);
    }

    public function uniqueColumns(string $table): array
    {
        $schema = DB::connection()->getDoctrineSchemaManager();
        $idx = $schema->listTableIndexes($table);
        $unique = [];
        foreach ($idx as $index) {
            if ($index->isUnique()) {
                foreach ($index->getColumns() as $c) {
                    $unique[$c] = true;
                }
            }
        }
        return array_keys($unique);
    }

    public function foreignKeys(string $table): array
    {
        $schema = DB::connection()->getDoctrineSchemaManager();
        return array_map(function ($fk) {
            return [
                'local_columns'   => $fk->getLocalColumns(),
                'foreign_table'   => $fk->getForeignTableName(),
                'foreign_columns' => $fk->getForeignColumns(),
                'on_update'       => $fk->onUpdate(),
                'on_delete'       => $fk->onDelete(),
                'name'            => $fk->getName(),
            ];
        }, $schema->listTableForeignKeys($table));
    }

    public function relationships(string $table): array
    {
        $rels = [];
        $schema = DB::connection()->getDoctrineSchemaManager();

        // belongsTo
        foreach ($this->foreignKeys($table) as $fk) {
            $localCol = $fk['local_columns'][0] ?? null;
            $foreignTable = $fk['foreign_table'];
            if ($localCol && Str::endsWith($localCol, '_id')) {
                $rels[] = [
                    'type' => 'belongsTo',
                    'related_table' => $foreignTable,
                    'fk' => $localCol,
                    'owner_key' => $fk['foreign_columns'][0] ?? 'id',
                ];
            }
        }

        // hasMany: other tables referencing this one
        foreach ($this->tables() as $other) {
            if ($other === $table) continue;
            foreach ($schema->listTableForeignKeys($other) as $fk) {
                if ($fk->getForeignTableName() === $table) {
                    $rels[] = [
                        'type' => 'hasMany',
                        'related_table' => $other,
                        'fk' => $fk->getLocalColumns()[0] ?? ($table . '_id'),
                        'local_key' => $fk->getForeignColumns()[0] ?? 'id',
                    ];
                }
            }
        }

        // many-to-many: pivot tables with exactly 2 FKs
        foreach ($this->tables() as $pivot) {
            $pFks = $schema->listTableForeignKeys($pivot);
            if (count($pFks) === 2) {
                $a = $pFks[0]->getForeignTableName();
                $b = $pFks[1]->getForeignTableName();
                if (in_array($table, [$a, $b], true)) {
                    $related = $a === $table ? $b : $a;
                    $rels[] = [
                        'type' => 'belongsToMany',
                        'related_table' => $related,
                        'pivot_table' => $pivot,
                    ];
                }
            }
        }

        return $rels;
    }
}
