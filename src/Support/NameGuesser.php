<?php

namespace MavenOutline\SmartScaffold\Support;

use Illuminate\Support\Str;

class NameGuesser
{
    public static function classFromTable(string $table): string
    {
        return Str::studly(Str::singular($table));
    }

    public static function varFromTable(string $table): string
    {
        return Str::camel(Str::singular($table));
    }

    public static function routeFromTable(string $table): string
    {
        return Str::kebab(Str::pluralStudly(self::classFromTable($table)));
    }
}
