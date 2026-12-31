<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Maps the URI to  [directory/]controller/method/params  using application/config/routes.php
 */
class CI_Router
{
    private CI_URI $uri;

    public string $directory = '';
    public string $class = '';
    public string $method = 'index';
    public array $params = [];
    public array $routes = [];

    private const PLACEHOLDERS = ['(:any)' => '(.+)', '(:num)' => '([0-9]+)', '(:segment)' => '([^/]+)', '(:alpha)' => '([a-zA-Z]+)', '(:alphanum)' => '([a-zA-Z0-9]+)'];

    public function __construct(CI_URI $uri)
    {
        $this->uri = $uri;
        $this->routes = load_config('routes', 'route');
        $this->resolve();
    }

    private function resolve(): void
    {
        $path = $this->uri->uri_string();
        $isHome = $path === '';

        if ($isHome) {
            $default = (string) ($this->routes['default_controller'] ?? '');
            if ($default === '') {
                show_error('Unable to determine what should be displayed. A default route has not been specified.');
            }
            $path = $default;
        }

        $segments = explode('/', $isHome ? $path : $this->match($path));
        $this->dispatch($segments);
    }

    /** Apply custom routes (regex with (:any)/(:num) placeholders, optional $1 back-references). */
    private function match(string $path): string
    {
        foreach ($this->routes as $pattern => $target) {
            if (in_array($pattern, ['default_controller', '404_override', 'translate_uri_dashes'], true) || ! is_string($target)) {
                continue;
            }
            $regex = strtr((string) $pattern, self::PLACEHOLDERS);
            if (preg_match('#^' . $regex . '$#', $path)) {
                return str_contains($target, '$') ? preg_replace('#^' . $regex . '$#', $target, $path) : $target;
            }
        }
        return $path;
    }

    private function dispatch(array $segments): void
    {
        $dashes = (bool) ($this->routes['translate_uri_dashes'] ?? false);
        $fix = static fn(string $s): string => $dashes ? str_replace('-', '_', $s) : $s;

        // Controllers may live in sub-folders: controllers/admin/Users.php
        $dir = '';
        while ($segments && is_dir(APPPATH . 'controllers/' . $dir . $segments[0]) && ! is_file($this->file($dir, $segments[0]))) {
            $dir .= array_shift($segments) . '/';
        }

        $class = $fix($segments[0] ?? '');
        if ($class === '' || ! is_file($this->file($dir, $class))) {
            $this->notFound(implode('/', $segments));
        }

        $this->directory = $dir;
        $this->class = $class;
        $this->method = $fix($segments[1] ?? 'index') ?: 'index';
        $this->params = array_slice($segments, 2);
    }

    /** Find the controller file (case-insensitive on the first letter, e.g. welcome -> Welcome.php). */
    private function file(string $dir, string $class): string
    {
        foreach ([ucfirst($class), $class, strtolower($class)] as $name) {
            $file = APPPATH . 'controllers/' . $dir . $name . '.php';
            if (is_file($file)) {
                return $file;
            }
        }
        return APPPATH . 'controllers/' . $dir . ucfirst($class) . '.php';
    }

    public function controller_file(): string
    {
        return $this->file($this->directory, $this->class);
    }

    private function notFound(string $page): void
    {
        $override = (string) ($this->routes['404_override'] ?? '');
        if ($override !== '' && is_file($this->file('', explode('/', $override)[0]))) {
            [$class, $method] = array_pad(explode('/', $override), 2, 'index');
            $this->class = $class;
            $this->method = $method;
            $this->directory = '';
            $this->params = [];
            return;
        }
        show_404($page);
    }
}
