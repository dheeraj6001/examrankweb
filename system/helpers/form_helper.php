<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

if (! function_exists('form_open')) {
    function form_open(string $action = '', array|string $attributes = ''): string
    {
        $attrs = is_array($attributes) ? $attributes : [];
        $attrs += ['method' => 'post'];
        $url = preg_match('#^(\w+:)?//#', $action) ? $action : site_url($action);
        return '<form action="' . html_escape($url) . '"' . _attrs($attrs) . '>' . PHP_EOL;
    }
}

if (! function_exists('form_close')) {
    function form_close(): string
    {
        return '</form>' . PHP_EOL;
    }
}

if (! function_exists('set_value')) {
    /** Re-populate a field from POST: value="<?= set_value('email') ?>" */
    function set_value(string $field, string $default = ''): string
    {
        return html_escape(get_instance()->input->post($field, $default));
    }
}
