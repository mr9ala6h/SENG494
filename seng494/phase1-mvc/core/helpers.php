<?php

function config(string $key): mixed
{
    static $config = null;
    if ($config === null) {
        $file = BASE_PATH . '/config/config.php';
        if (!is_file($file)) {
            exit('Missing config/config.php — copy config/config.example.php and fill it in.');
        }
        $config = require $file;
    }
    return $config[$key] ?? null;
}

/** Escape output for HTML (use on every value printed in a view). */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim(config('base_url'), '/') . '/' . ltrim($path, '/');
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

/** Old input after a failed submit, otherwise the default value. */
function old(string $field, mixed $default = ''): string
{
    static $old = null;
    $old ??= Session::pull('old', []);
    return e($old[$field] ?? $default);
}
