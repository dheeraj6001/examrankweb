<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Core helper functions (PHP 7.4 and 8).
 */

// String functions PHP 8 has built in, for PHP 7.4.
if (! function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

if (! function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool
    {
        return strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}

if (! function_exists('str_ends_with')) {
    function str_ends_with(string $haystack, string $needle): bool
    {
        return $needle === '' || substr($haystack, -strlen($needle)) === $needle;
    }
}

if (! function_exists('get_instance')) {
    /** Return the running controller (the "CI" super object). */
    function get_instance(): ?CI_Controller
    {
        return CI_Controller::get_instance();
    }
}

if (! function_exists('load_config')) {
    /** Read application/config/<name>.php and return its variable (default: $config). */
    function load_config(string $name, string $var = 'config'): array
    {
        $files = [APPPATH . 'config/' . ENVIRONMENT . '/' . $name . '.php', APPPATH . 'config/' . $name . '.php'];
        foreach ($files as $file) {
            if (is_file($file)) {
                $$var = [];
                include $file;
                return is_array($$var) ? $$var : [];
            }
        }
        return [];
    }
}

if (! function_exists('config_item')) {
    function config_item(string $key)
    {
        $CI = get_instance();
        return $CI === null ? null : $CI->config->item($key);
    }
}

if (! function_exists('html_escape')) {
    function html_escape($var, bool $double_encode = true)
    {
        if (is_array($var)) {
            return array_map(static fn($v) => html_escape($v, $double_encode), $var);
        }
        return htmlspecialchars((string) $var, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', $double_encode);
    }
}

if (! function_exists('is_https')) {
    function is_https(): bool
    {
        return (! empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
            || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
            || ($_SERVER['SERVER_PORT'] ?? '') === '443';
    }
}

if (! function_exists('is_cli')) {
    function is_cli(): bool
    {
        return PHP_SAPI === 'cli' || defined('STDIN');
    }
}

if (! function_exists('log_message')) {
    /** Minimal file logger. Levels: error, debug, info. Enabled by config log_threshold (0 = off). */
    function log_message(string $level, string $message): void
    {
        static $cfg = null;
        $cfg ??= load_config('config');
        if ((int) ($cfg['log_threshold'] ?? 0) === 0) {
            return;
        }
        $dir = ($cfg['log_path'] ?? '') !== '' ? rtrim($cfg['log_path'], '/\\') . '/' : APPPATH . 'logs/';
        if (is_dir($dir) && is_writable($dir)) {
            $line = date('Y-m-d H:i:s') . ' [' . strtoupper($level) . '] ' . $message . PHP_EOL;
            file_put_contents($dir . 'log-' . date('Y-m-d') . '.log', $line, FILE_APPEND | LOCK_EX);
        }
    }
}

if (! function_exists('set_status_header')) {
    function set_status_header(int $code = 200): void
    {
        if (! is_cli()) {
            http_response_code($code);
        }
    }
}

if (! function_exists('render_error')) {
    /** Render application/views/errors/html|cli/<template>.php and stop. */
    function render_error(string $template, string $heading, string $message, int $status): void
    {
        set_status_header($status);
        $dir = is_cli() ? 'cli' : 'html';
        $file = VIEWPATH . 'errors/' . $dir . '/' . $template . '.php';
        $message = is_cli() ? $message : '<p>' . html_escape($message) . '</p>';
        if (is_file($file)) {
            include $file;
        } else {
            echo $heading . ': ' . strip_tags($message);
        }
        exit(1);
    }
}

if (! function_exists('show_error')) {
    function show_error(string $message, int $status_code = 500, string $heading = 'An Error Was Encountered'): void
    {
        log_message('error', $message);
        render_error('error_general', $heading, $message, $status_code);
    }
}

if (! function_exists('show_404')) {
    function show_404(string $page = '', bool $log = true): void
    {
        if ($log) {
            log_message('error', '404 Page Not Found: ' . $page);
        }
        render_error('error_404', '404 Page Not Found', 'The page you requested was not found.', 404);
    }
}

if (! function_exists('_exception_handler')) {
    function _exception_handler(Throwable $e): void
    {
        log_message('error', get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        if (ENVIRONMENT === 'development') {
            set_status_header(500);
            if (is_cli()) {
                echo $e, PHP_EOL;
            } else {
                echo '<pre style="padding:1em;border:1px solid #c33;background:#fee">' . html_escape((string) $e) . '</pre>';
            }
            return;
        }
        show_error('Something went wrong. Please try again later.');
    }
}
