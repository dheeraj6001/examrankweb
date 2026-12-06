<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Small helpers the converted (Jinja-style) templates rely on. */
if (!function_exists('jget')) {
    /** a.b / a['b'] without notices: null when missing. */
    function jget(mixed $o, mixed $k): mixed
    {
        if (is_array($o)) {
            return $o[$k] ?? null;
        }
        return is_object($o) ? ($o->$k ?? null) : null;
    }
    function jlist(mixed $v): array
    {
        return is_array($v) ? array_values($v) : [];
    }
    function jlen(mixed $v): int
    {
        return is_array($v) ? count($v) : mb_strlen((string) $v);
    }
    function jin(mixed $needle, mixed $hay): bool
    {
        return is_array($hay) ? in_array($needle, $hay, false) : str_contains((string) $hay, (string) $needle);
    }
    /** Jinja range(a, b) stops before b. */
    function jrange(int $a, ?int $b = null): array
    {
        return $b === null ? ($a > 0 ? range(0, $a - 1) : []) : ($b > $a ? range($a, $b - 1) : []);
    }
    /** selectattr('free') / selectattr('category', 'equalto', 'x') */
    function jselectattr(mixed $list, string $attr, ?string $test = null, mixed $value = null): array
    {
        return array_values(array_filter(jlist($list), static fn($i) => $test === 'equalto' ? jget($i, $attr) == $value : (bool) jget($i, $attr)));
    }
    function jmap(mixed $list, string $attr): array
    {
        return array_map(static fn($i) => jget($i, $attr), jlist($list));
    }
    function jsum(mixed $list, string $attr): float|int
    {
        return array_sum(jmap($list, $attr));
    }
}

/**
 * Renders a template (pages/*.php, base.php, partials/*.php).
 *
 * A page starts with $this->layout('base') and fills the layout's blocks:
 *     <?php $this->start('content'); ?> ...html... <?php $this->stop(); ?>
 * base.php prints a block with $this->block('content') (or its own default
 * when the page didn't fill it). Partials are included with
 * $this->insert('partials/navbar'), and partials that only hold reusable
 * functions (lead.php, blog_card.php) with $this->macros('partials/lead').
 */
class Theme_view
{
    /** Variables every template can use, so none is ever undefined. */
    private const DEFAULTS = [
        'seo' => null, 'post' => null, 'related' => [], 'posts' => [], 'categories' => [],
        'category' => '', 'page' => 1, 'total_pages' => 1, 'total' => 0, 'blog_url' => null,
        'er_brand' => [],
    ];

    private array $data;
    private array $blocks = [];
    private array $open = [];
    private ?string $layout = null;
    private array $macroCache = [];

    private function __construct(array $data)
    {
        $this->data = array_merge(self::DEFAULTS, ['er_brand' => Seo::brand()], self::bootstrap(), $data);
    }

    /** templates/<theme>/bootstrap.php (optional): returns variables every template can use. */
    private static function bootstrap(): array
    {
        $file = VIEWPATH . 'templates/' . get_instance()->config->item('active_theme') . '/bootstrap.php';
        return is_file($file) ? (array) (static fn() => include $file)() : [];
    }

    public static function render(string $template, array $data = []): string
    {
        $view = new self($data);
        $html = $view->run($template, $view->data, true);
        // A page with a layout only fills blocks; the layout makes the HTML.
        while ($view->layout !== null) {
            $layout = $view->layout;
            $view->layout = null;
            $html = $view->run($layout, $view->data);
        }
        return $html;
    }

    private function file(string $template): string
    {
        $file = VIEWPATH . 'templates/' . get_instance()->config->item('active_theme') . '/' . $template . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("Template not found: $template");
        }
        return $file;
    }

    private function run(string $__template, array $__vars, bool $__export = false): string
    {
        $__file = $this->file($__template);
        unset($__vars['__file'], $__vars['__template'], $__vars['__vars']);
        extract($__vars, EXTR_SKIP);
        ob_start();
        try {
            include $__file;
        } catch (Throwable $err) {
            ob_end_clean();
            throw $err;
        }
        if ($__export) {
            // variables the page set itself are visible to its layout (like Jinja's {% set %})
            $__own = get_defined_vars();
            unset($__own['__template'], $__own['__vars'], $__own['__file'], $__own['__export'], $__own['err']);
            $this->data = array_merge($this->data, array_diff_key($__own, $this->data));
        }
        return ob_get_clean();
    }

    // ---- used inside templates

    public function layout(string $template): void
    {
        $this->layout = $template;
    }

    public function start(string $name): void
    {
        $this->open[] = $name;
        ob_start();
    }

    public function stop(): void
    {
        $name = array_pop($this->open);
        $this->blocks[$name] = ob_get_clean();
    }

    /** Prints a block the page filled; false when it didn't (show the default). */
    public function block(string $name): bool
    {
        if (!array_key_exists($name, $this->blocks)) {
            return false;
        }
        echo $this->blocks[$name];
        return true;
    }

    public function insert(string $template, array $vars = []): void
    {
        echo $this->run($template, array_merge($this->data, $vars));
    }

    /** The functions a macro partial returns, eg. $lead['popup'](...). */
    public function macros(string $template): array
    {
        if (!isset($this->macroCache[$template])) {
            $__file = $this->file($template);
            extract($this->data, EXTR_SKIP);
            ob_start();
            $macros = include $__file;
            ob_end_clean();
            $this->macroCache[$template] = $macros;
        }
        return $this->macroCache[$template];
    }

    /**
     * URL of a file in assets/. Paths are written as in the original theme
     * (themes/examrankers/css/style.css, js/lead-capture.js). $version adds
     * ?v=<modified time> so browsers never use an old cached copy.
     */
    public function asset(string $path, bool $version = false): string
    {
        $path = preg_replace('#^themes/[^/]+/#', '', ltrim($path, '/'));
        $rel = 'assets/' . get_instance()->config->item('active_theme') . '/' . $path;
        $url = BASE_PATH . '/' . $rel;
        if ($version && is_file(FCPATH . $rel)) {
            $url .= '?v=' . filemtime(FCPATH . $rel);
        }
        return $url;
    }

    /** A root-relative link ("/pricing") with the site's base path in front. */
    public function url($url): string
    {
        $url = (string) $url;
        if ($url === '' || $url[0] !== '/' || substr($url, 0, 2) === '//') {
            return $url;   // relative, external or protocol-relative
        }
        if (BASE_PATH !== '' && ($url === BASE_PATH || strpos($url, BASE_PATH . '/') === 0)) {
            return $url;   // already has it (eg. from asset())
        }
        return BASE_PATH . $url;
    }

    /** Loop details, like Jinja's loop.index / loop.first / loop.last. */
    public function loop(int $i, array $list): array
    {
        $count = count($list);
        return ['index' => $i + 1, 'index0' => $i, 'first' => $i === 0, 'last' => $i === $count - 1, 'length' => $count];
    }
}
