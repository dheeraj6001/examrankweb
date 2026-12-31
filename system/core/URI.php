<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

class CI_URI
{
    public string $uri_string = '';
    public array $segments = [];

    public function __construct()
    {
        $this->uri_string = $this->detect();
        $this->segments = $this->uri_string === '' ? [] : explode('/', $this->uri_string);
    }

    /** segment(1) is the first segment. */
    public function segment(int $n, $default = null)
    {
        return $this->segments[$n - 1] ?? $default;
    }

    public function segment_array(): array
    {
        return $this->segments;
    }

    public function total_segments(): int
    {
        return count($this->segments);
    }

    public function uri_string(): string
    {
        return $this->uri_string;
    }

    /** Work out the request path relative to the script (works with and without mod_rewrite). */
    private function detect(): string
    {
        if (is_cli()) {
            return $this->clean(implode('/', array_slice($_SERVER['argv'] ?? [], 1)));
        }

        $path = $_SERVER['PATH_INFO'] ?? null;
        if ($path === null) {
            $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
            $script = $_SERVER['SCRIPT_NAME'] ?? '';
            if (! str_ends_with($script, '.php')) {   // PHP dev server sets it to the request path
                $script = '/index.php';
            }
            if ($script !== '' && str_starts_with($path, $script)) {
                $path = substr($path, strlen($script));
            } elseif ($script !== '' && str_starts_with($path, dirname($script)) && dirname($script) !== '/') {
                $path = substr($path, strlen(dirname($script)));
            }
        }
        return $this->clean(rawurldecode($path));
    }

    private function clean(string $path): string
    {
        $path = trim(preg_replace('#/+#', '/', $path), '/');
        $suffix = (string) (get_instance_config('url_suffix') ?? '');
        if ($suffix !== '' && str_ends_with($path, $suffix)) {
            $path = substr($path, 0, -strlen($suffix));
        }

        $permitted = (string) (get_instance_config('permitted_uri_chars') ?? '');
        if ($permitted !== '' && $path !== '' && ! preg_match('/^[' . $permitted . ']+$/iu', str_replace('/', '', $path))) {
            show_error('The URI you submitted has disallowed characters.', 400);
        }
        return $path;
    }
}

/** Config is needed before the controller exists, so read it straight from the Config object. */
function get_instance_config(string $key)
{
    global $CFG;
    return $CFG === null ? null : $CFG->item($key);
}
