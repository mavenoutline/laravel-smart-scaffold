<?php

namespace MavenOutline\SmartScaffold\Support;

class Stub
{
    public static function path(string $name): string
    {
        $custom = config('smart-scaffold.stubs_path') . '/' . $name;
        if (is_file($custom)) {
            return $custom;
        }
        return __DIR__ . '/../../stubs/' . $name;
    }

    public static function render(string $name, array $vars): string
    {
        $content = file_get_contents(self::path($name));
        foreach ($vars as $key => $value) {
            if (is_array($value)) {
                $value = json_encode($value);
            }
            $content = str_replace('{{' . $key . '}}', (string)$value, $content);
        }
        return $content;
    }
}
