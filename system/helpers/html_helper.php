<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

if (! function_exists('css_tag')) {
    /** css_tag('assets/css/app.css') */
    function css_tag(string $path, array|string $attributes = ''): string
    {
        $href = preg_match('#^(\w+:)?//#', $path) ? $path : base_url($path);
        return '<link rel="stylesheet" href="' . html_escape($href) . '"' . _attrs($attributes) . '>' . PHP_EOL;
    }
}

if (! function_exists('js_tag')) {
    function js_tag(string $path, array|string $attributes = ''): string
    {
        $src = preg_match('#^(\w+:)?//#', $path) ? $path : base_url($path);
        return '<script src="' . html_escape($src) . '"' . _attrs($attributes) . '></script>' . PHP_EOL;
    }
}

if (! function_exists('img_tag')) {
    function img_tag(string $path, string $alt = '', array|string $attributes = ''): string
    {
        $src = preg_match('#^(\w+:)?//#', $path) ? $path : base_url($path);
        return '<img src="' . html_escape($src) . '" alt="' . html_escape($alt) . '"' . _attrs($attributes) . '>';
    }
}

if (! function_exists('e')) {
    /** Short alias for escaping output in views: <?= e($title) ?> */
    function e(mixed $value): string
    {
        if ($value === null || $value === false) {
            return '';
        }
        return $value === true ? 'True' : (string) html_escape($value);
    }
}
