<?php

namespace MavenOutline\SmartScaffold\Traits;

use Illuminate\Filesystem\Filesystem;

trait InteractsWithFilesystem
{
    protected Filesystem $files;

    protected function ensureDir(string $path): void
    {
        $this->files ??= new Filesystem();
        if (! $this->files->isDirectory($path)) {
            $this->files->makeDirectory($path, 0755, true);
        }
    }

    protected function putFile(string $path, string $contents, bool $force = false): void
    {
        $this->ensureDir(dirname($path));
        if (! $force && file_exists($path)) {
            throw new \RuntimeException("File exists: $path");
        }
        file_put_contents($path, $contents);
    }
}
