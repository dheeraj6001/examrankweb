<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

class CI_Input
{
    public function get(?string $key = null, mixed $default = null): mixed
    {
        return $this->fetch($_GET, $key, $default);
    }

    public function post(?string $key = null, mixed $default = null): mixed
    {
        return $this->fetch($_POST, $key, $default);
    }

    public function post_get(string $key, mixed $default = null): mixed
    {
        return $this->post($key) ?? $this->get($key, $default);
    }

    public function server(string $key, mixed $default = null): mixed
    {
        return $_SERVER[strtoupper($key)] ?? $default;
    }

    public function cookie(?string $key = null, mixed $default = null): mixed
    {
        return $this->fetch($_COOKIE, $key, $default);
    }

    public function method(bool $upper = false): string
    {
        $m = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        return $upper ? strtoupper($m) : strtolower($m);
    }

    public function is_ajax_request(): bool
    {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
    }

    public function ip_address(): string
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }

    public function user_agent(): string
    {
        return (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    }

    public function set_cookie(string $name, string $value = '', int $expire = 0, array $options = []): void
    {
        $cfg = get_instance()->config;
        setcookie($cfg->item('cookie_prefix') . $name, $value, [
            'expires'  => $expire > 0 ? time() + $expire : 0,
            'path'     => $options['path'] ?? ($cfg->item('cookie_path') ?: '/'),
            'domain'   => $options['domain'] ?? (string) $cfg->item('cookie_domain'),
            'secure'   => $options['secure'] ?? (bool) $cfg->item('cookie_secure'),
            'httponly' => $options['httponly'] ?? (bool) $cfg->item('cookie_httponly'),
            'samesite' => $options['samesite'] ?? ($cfg->item('cookie_samesite') ?: 'Lax'),
        ]);
    }

    /** Fetch one value (or all) from an input array; strings are trimmed of control characters. */
    private function fetch(array $source, ?string $key, mixed $default): mixed
    {
        if ($key === null) {
            return $this->clean($source);
        }
        return array_key_exists($key, $source) ? $this->clean($source[$key]) : $default;
    }

    private function clean(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map([$this, 'clean'], $value);
        }
        return is_string($value) ? preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value) : $value;
    }
}
