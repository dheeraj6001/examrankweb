<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

class CI_Loader
{
    private array $loadedHelpers = [];
    private array $viewVars = [];
    private int $obLevel;

    public function __construct(private CI_Controller $CI)
    {
        $this->obLevel = ob_get_level();
    }

    /** Apply application/config/autoload.php */
    public function initialize(): void
    {
        $autoload = load_config('autoload', 'autoload');
        foreach ($autoload['packages'] ?? [] as $path) {
            $this->add_package_path($path);
        }
        foreach ($autoload['config'] ?? [] as $c) {
            $this->CI->config->load($c);
        }
        $this->helper($autoload['helper'] ?? []);
        foreach ($autoload['libraries'] ?? [] as $alias => $lib) {
            $this->library($lib, [], is_string($alias) ? $alias : null);
        }
        foreach ($autoload['model'] ?? [] as $alias => $model) {
            $this->model($model, is_string($alias) ? $alias : null);
        }
    }

    private array $packages = [];

    public function add_package_path(string $path): static
    {
        $this->packages[] = rtrim($path, '/\\') . '/';
        return $this;
    }

    /** $this->load->view('name', ['key' => 'value'], false)  — pass true as 3rd argument to return the HTML. */
    public function view(string $view, array $data = [], bool $return = false): string|static
    {
        $file = $this->find('views', $view) ?? show_error('Unable to load the requested view: ' . $view);
        $this->viewVars = array_merge($this->viewVars, $data);

        $html = (static function (string $__file, array $__vars): string {
            extract($__vars, EXTR_SKIP);
            ob_start();
            try {
                include $__file;
            } catch (Throwable $e) {
                ob_end_clean();
                throw $e;
            }
            return (string) ob_get_clean();
        })($file, $this->viewVars);

        if ($return) {
            return $html;
        }
        $this->CI->output->append_output($html);
        return $this;
    }

    /** Share variables with every view loaded afterwards. */
    public function vars(array|string $vars, mixed $value = null): static
    {
        $this->viewVars = array_merge($this->viewVars, is_array($vars) ? $vars : [$vars => $value]);
        return $this;
    }

    public function helper(string|array $helpers): static
    {
        foreach ((array) $helpers as $name) {
            $name = strtolower(str_replace('_helper', '', $name)) . '_helper';
            if (isset($this->loadedHelpers[$name])) {
                continue;
            }
            // application helpers (MY_ extension) are loaded after the system one
            foreach ([BASEPATH . 'helpers/' . $name . '.php', APPPATH . 'helpers/' . $name . '.php', APPPATH . 'helpers/MY_' . $name . '.php'] as $file) {
                if (is_file($file)) {
                    require_once $file;
                    $this->loadedHelpers[$name] = true;
                }
            }
            if (! isset($this->loadedHelpers[$name])) {
                show_error('Unable to load the requested helper: ' . $name);
            }
        }
        return $this;
    }

    /** Load a class from application/libraries (and extend it with MY_ if present). */
    public function library(string $name, array $params = [], ?string $alias = null): static
    {
        $property = $alias ?? strtolower($name);
        if (isset($this->CI->$property)) {
            return $this;
        }
        $file = $this->find('libraries', $name) ?? show_error('Unable to load the requested library: ' . $name);
        require_once $file;
        $class = class_exists($name, false) ? $name : 'CI_' . $name;
        $this->CI->$property = new $class($params);
        return $this;
    }

    public function model(string $name, ?string $alias = null): static
    {
        $property = $alias ?? basename($name);
        if (isset($this->CI->$property)) {
            return $this;
        }
        $file = $this->find('models', $name) ?? show_error('Unable to locate the model: ' . $name);
        require_once $file;
        $class = basename($name);
        $this->CI->$property = new $class();
        return $this;
    }

    public function config(string $file, bool $sections = false): static
    {
        $this->CI->config->load($file, $sections);
        return $this;
    }

    /** Look for $dir/$name.php in the application, loaded packages and (for views) VIEWPATH. */
    private function find(string $dir, string $name): ?string
    {
        $name = trim($name, '/');
        $name = preg_replace('/\.php$/', '', $name);
        $roots = $dir === 'views' ? [VIEWPATH] : [APPPATH . $dir . '/'];
        foreach ($this->packages as $p) {
            $roots[] = $p . $dir . '/';
        }
        foreach ($roots as $root) {
            foreach ([$name, ucfirst($name), strtolower($name)] as $n) {
                if (is_file($root . $n . '.php')) {
                    return $root . $n . '.php';
                }
            }
        }
        return null;
    }
}
