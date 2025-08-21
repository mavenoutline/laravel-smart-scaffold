<?php

return [
    // Namespace for generated PHP classes (root). Typically 'App'.
    'namespace' => 'App',

    // Output directories (relative to base_path()).
    'paths' => [
        'models'      => 'app/Models',
        'controllers' => 'app/Http/Controllers',
        'requests'    => 'app/Http/Requests',
        'resources'   => 'app/Http/Resources',
        'policies'    => 'app/Policies',
        'factories'   => 'database/factories',
        'seeders'     => 'database/seeders',
        'routes'      => 'routes',
        'views'       => 'resources/views',
        'inertia'     => 'resources/js/Pages',
        'tests'       => 'tests/Feature',
    ],

    // Custom stubs root; copy stubs there to override vendor defaults.
    'stubs_path' => base_path('resources/smart-scaffold/stubs'),

    // Validation rules mapping by DB type (Doctrine types).
    // {{length}} and {{allowed}} placeholders are replaced where relevant.
    'validation_map' => [
        'string'   => 'string|max:{{length}}',
        'text'     => 'string',
        'boolean'  => 'boolean',
        'integer'  => 'integer',
        'bigint'   => 'integer',
        'smallint' => 'integer',
        'decimal'  => 'numeric',
        'float'    => 'numeric',
        'date'     => 'date',
        'datetime' => 'date',
        'datetimetz' => 'date',
        'time'     => 'date_format:H:i:s',
        'json'     => 'array',
        'uuid'     => 'uuid',
        'guid'     => 'uuid',
        'enum'     => 'in:{{allowed}}',
    ],
];
