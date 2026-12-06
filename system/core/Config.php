<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

class CI_Config
{
    public array $config = [];

    public function __construct()
    {
        $this->config = load_config('config');

        if (($this->config['base_url'] ?? '') === '') {
            $scheme = is_https() ? 'https' : 'http';
            $host   = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost';
            $dir    = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
            $this->config['base_url'] = $scheme . '://' . $host . rtrim($dir, '/') . '/';
        }
    }

    public function item(string $key, ?string $index = null): mixed
    {
        if ($index !== null) {
            return $this->config[$index][$key] ?? null;
        }
        return $this->config[$key] ?? null;
    }

    public function set_item(string $key, mixed $value): void
    {
        $this->config[$key] = $value;
    }

    /** Load an extra config file from application/config. */
    public function load(string $file = 'config', bool $use_sections = false): bool
    {
        $loaded = load_config($file);
        if ($loaded === []) {
            return false;
        }
        if ($use_sections) {
            $this->config[$file] = array_merge($this->config[$file] ?? [], $loaded);
        } else {
            $this->config = array_merge($this->config, $loaded);
        }
        return true;
    }

    public function base_url(string $uri = ''): string
    {
        return rtrim((string) $this->config['base_url'], '/') . '/' . ltrim($uri, '/');
    }

    public function site_url(string|array $uri = '', ?string $protocol = null): string
    {
        $uri = is_array($uri) ? implode('/', $uri) : trim($uri, '/');
        $url = $this->base_url();
        $index = (string) ($this->config['index_page'] ?? '');
        $suffix = $uri !== '' ? (string) ($this->config['url_suffix'] ?? '') : '';

        $path = trim($index . '/' . $uri, '/');
        $url = $url . $path . ($uri !== '' ? $suffix : '');

        if ($protocol !== null) {
            $url = preg_replace('#^[a-z]+://#i', ($protocol === '' ? '//' : $protocol . '://'), $url);
        }
        return $url;
    }
}
