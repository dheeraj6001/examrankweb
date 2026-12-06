<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

if (! function_exists('site_url')) {
    function site_url(string|array $uri = '', ?string $protocol = null): string
    {
        return get_instance()->config->site_url($uri, $protocol);
    }
}

if (! function_exists('base_url')) {
    /** base_url('assets/css/app.css') */
    function base_url(string $uri = '', ?string $protocol = null): string
    {
        $url = get_instance()->config->base_url($uri);
        return $protocol === null ? $url : preg_replace('#^[a-z]+://#i', ($protocol === '' ? '//' : $protocol . '://'), $url);
    }
}

if (! function_exists('current_url')) {
    function current_url(): string
    {
        return site_url(get_instance()->uri->uri_string());
    }
}

if (! function_exists('uri_string')) {
    function uri_string(): string
    {
        return get_instance()->uri->uri_string();
    }
}

if (! function_exists('anchor')) {
    function anchor(string $uri = '', string $title = '', array|string $attributes = ''): string
    {
        $href = preg_match('#^(\w+:)?//#i', $uri) || str_starts_with($uri, '#') || str_starts_with($uri, 'mailto:') ? $uri : site_url($uri);
        $title = $title === '' ? $href : $title;
        return '<a href="' . html_escape($href) . '"' . _attrs($attributes) . '>' . $title . '</a>';
    }
}

if (! function_exists('redirect')) {
    function redirect(string $uri = '', int $code = 302): never
    {
        $url = preg_match('#^https?://#i', $uri) ? $uri : site_url($uri);
        get_instance()->output->redirect($url, $code);
    }
}

if (! function_exists('url_title')) {
    /** "Hello World!" -> "hello-world" */
    function url_title(string $str, string $separator = '-', bool $lowercase = true): string
    {
        $str = preg_replace('/[^\p{L}\p{N}\s_-]+/u', '', strip_tags($str));
        $str = trim(preg_replace('/[\s_-]+/', $separator, $str), $separator);
        return $lowercase ? mb_strtolower($str) : $str;
    }
}

if (! function_exists('_attrs')) {
    function _attrs(array|string $attributes): string
    {
        if (is_string($attributes)) {
            return $attributes === '' ? '' : ' ' . $attributes;
        }
        $out = '';
        foreach ($attributes as $k => $v) {
            $out .= ' ' . $k . '="' . html_escape($v) . '"';
        }
        return $out;
    }
}
