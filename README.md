# @mavenoutline/laravel-smart-scaffold

DB-first code generator for Laravel: models, controllers, requests, resources, routes, and optional frontend (Blade/Inertia).

# Laravel Smart Scaffold

Generate Laravel code from an **existing database** (DB-first):
- Models (fillable, casts, relationships)
- Controllers (web, inertia, or API)
- Form Requests (validation from schema)
- API Resources
- Policies / Factories / Seeders / Tests (optional)
- Routes (web or api)
- Frontend (Blade or Inertia + React)

## Install

```bash
composer require mavenoutline/laravel-smart-scaffold --dev
php artisan vendor:publish --tag=smart-scaffold-config
php artisan vendor:publish --tag=smart-scaffold-stubs  # optional to customize
```

## Usage

```bash
php artisan make:smart-scaffold   --tables=users,posts,comments   --frontend=inertia   --api --policy --factory --seeder --tests --force
```

### Options
- `--tables=` only include specified tables (CSV)
- `--except=` exclude tables (CSV)
- `--frontend=blade|inertia|none`
- `--api` generate API controllers + resources + api routes
- `--policy`, `--factory`, `--seeder`, `--tests`
- `--namespace=` override base namespace (default `App`)
- `--force` overwrite files
- `--dry` preview without writing files

### Relationships
- `belongsTo` from `*_id` foreign keys
- `hasMany` from other tables referencing the current
- `belongsToMany` inferred via pivot tables with exactly 2 foreign keys

### Validation
Rules inferred from column types + nullability via `config/smart-scaffold.php` → `validation_map`.
Unique indexes add `unique:table,column` (update uses `{{id}}` placeholder).

### Inertia mode
Controllers return `Inertia::render(...)` and Resources. TSX pages placed in `resources/js/Pages/{Model}/...`.Make sure your app is already set up with Inertia + React.

### Blade mode
Simple Bootstrap-ready pages are generated. A minimal `layouts.app` will be created if missing.

> This package is **DB-first**; it does not generate migrations.

---

## Customize stubs

Publish stubs and edit anything:
```
php artisan vendor:publish --tag=smart-scaffold-stubs
# then edit resources/smart-scaffold/stubs/*
```

## Safety
- Won’t overwrite without `--force`
- Routes appended idempotently
- `--dry` shows targets without writing

## License
MIT
