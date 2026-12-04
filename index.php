<?php
/**
 * ExamRankers website: every request comes through this file (see .htaccess).
 *
 *   1. Constants      settings for the whole site (API address, paths, ...)
 *   2. Classes        Request, Router, View, Seo, Api, Blog, Site
 *   3. Routes         which URL shows which page
 *
 * Pages live in pages/<name>.php and are rendered inside base.php.
 * Shared pieces (navbar, footer, demo form, ...) are in partials/.
 * SEO titles, descriptions and FAQs for every page are in data/seo.php.
 *
 * Add a page: create pages/my-page.php (copy any page in pages/), add a
 * route below with $router->page('/my-page', 'my-page'), and give it an
 * entry in data/seo.php so it gets a title, description and sitemap line.
 */

/* ======================================================================
 * 1. Constants
 * Values can be overridden with environment variables (SetEnv in
 * .htaccess, or the server's settings) without editing this file.
 * ==================================================================== */

define('APP_ROOT', __DIR__);

// PHP's built-in server (php -S localhost:8000 index.php) has no .htaccess:
// let it serve real files such as assets/ itself.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))
    && !preg_match('#^/(pages|partials|data)/|\.php$#', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}
define('APP_DEBUG', getenv('APP_DEBUG') === '1');

// The API server (apibackend): blog posts are read from it and the
// demo / enquiry forms post to it.
define('API_URL', rtrim(getenv('API_URL') ?: 'https://sea-lion-app-fykn7.ondigitalocean.app', '/'));
define('API_TIMEOUT', 8);

// The institute whose blog posts this site shows (the API looks it up by domain).
define('SITE_HOST', getenv('SITE_HOST') ?: 'examrankers.com');

// Canonical address for SEO tags and the sitemap, eg. https://examrankers.com.
// Empty: taken from the request (scheme + host, without "www.").
define('SITE_URL', rtrim(getenv('SITE_URL') ?: '', '/'));

// Folder the site is served from: "" at a domain's root, "/examrankersweb"
// when opened as http://localhost/examrankersweb/. Detected automatically.
define('BASE_PATH', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/'));

define('PAGES_DIR', APP_ROOT . '/pages');
define('ASSETS_DIR', APP_ROOT . '/assets');
define('SEO_FILE', APP_ROOT . '/data/seo.php');

define('BLOG_PAGE_SIZE', 9);

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');


/** HTML-escape a value for output. */
function e($value): string
{
    if ($value === null || $value === false) {
        return '';
    }
    if ($value === true) {
        return 'True';
    }
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


/* ======================================================================
 * 2. Classes
 * ==================================================================== */

/** The current request: method, path (without BASE_PATH) and query string. */
class Request
{
    public string $method;
    public string $path;
    public array $query;

    public function __construct()
    {
        $this->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        if (BASE_PATH !== '' && strpos($path, BASE_PATH) === 0) {
            $path = substr($path, strlen(BASE_PATH));
        }
        $path = preg_replace('#^/index\.php#', '', $path);
        $this->path = '/' . trim(rawurldecode($path), '/');
        $this->query = $_GET;
    }

    public function get(string $key, $default = null)
    {
        $value = $this->query[$key] ?? $default;
        return is_string($value) ? trim($value) : $default;
    }

    /** scheme://host of this request, without "www." */
    public static function origin(): string
    {
        $proto = strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')[0]));
        if (!in_array($proto, ['http', 'https'], true)) {
            $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        }
        $host = strtolower($_SERVER['HTTP_HOST'] ?? 'localhost');
        if (strpos($host, 'www.') === 0) {
            $host = substr($host, 4);
        }
        return $proto . '://' . $host;
    }
}


/** Matches the request path against the routes and calls the handler. */
class Router
{
    private array $routes = [];
    private array $redirects = [];
    private $fallback;

    /** $pattern may contain {name} parts, eg. /blog/{slug}. */
    public function get(string $pattern, callable $handler): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[A-Za-z0-9_-]+)', $pattern) . '$#';
        $this->routes[] = [$regex, $handler];
    }

    /** A plain page: pages/<template>.php with its SEO entry. */
    public function page(string $path, string $template): void
    {
        $this->get($path, fn () => Site::page($template));
    }

    /** Old URL, permanently moved (301). */
    public function redirect(string $from, string $to): void
    {
        $this->redirects[$from] = $to;
    }

    public function fallback(callable $handler): void
    {
        $this->fallback = $handler;
    }

    public function dispatch(Request $request): void
    {
        if (!in_array($request->method, ['GET', 'HEAD'], true)) {
            Response::send('Method not allowed', 405, 'text/plain');
            return;
        }
        if (isset($this->redirects[$request->path])) {
            Response::redirect($this->redirects[$request->path]);
            return;
        }
        foreach ($this->routes as [$regex, $handler]) {
            if (preg_match($regex, $request->path, $m)) {
                $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
                $handler($request, ...array_values($params));
                return;
            }
        }
        ($this->fallback)($request);
    }
}


class Response
{
    public static function send(string $body, int $status = 200, string $type = 'text/html'): void
    {
        http_response_code($status);
        header("Content-Type: $type; charset=utf-8");
        echo $body;
    }

    public static function redirect(string $to, int $status = 301): void
    {
        $query = $_SERVER['QUERY_STRING'] ?? '';
        header('Location: ' . BASE_PATH . $to . ($query !== '' ? "?$query" : ''), true, $status);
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
class View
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
        $this->data = array_merge(self::DEFAULTS, ['er_brand' => Seo::brand()], $data);
    }

    public static function render(string $template, array $data = []): string
    {
        $view = new self($data);
        $html = $view->run($template, $view->data);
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
        $file = APP_ROOT . '/' . $template . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("Template not found: $template");
        }
        return $file;
    }

    private function run(string $__template, array $__vars): string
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
        $path = preg_replace('#^themes/examrankers/#', '', ltrim($path, '/'));
        $url = BASE_PATH . '/assets/' . $path;
        if ($version && is_file(ASSETS_DIR . '/' . $path)) {
            $url .= '?v=' . filemtime(ASSETS_DIR . '/' . $path);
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


/** Titles, descriptions, canonical URLs and structured data (data/seo.php). */
class Seo
{
    private static ?array $data = null;

    private static function data(): array
    {
        return self::$data ??= require SEO_FILE;
    }

    public static function brand(): array
    {
        return self::data()['brand'];
    }

    public static function pages(): array
    {
        return self::data()['pages'];
    }

    public static function redirects(): array
    {
        return self::data()['redirects'];
    }

    public static function origin(): string
    {
        return SITE_URL !== '' ? SITE_URL : Request::origin() . BASE_PATH;
    }

    private static function path(string $slug): string
    {
        return $slug === 'home' ? '/' : '/' . $slug;
    }

    private static function json(array $graph): string
    {
        $json = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return str_replace('</', '<\\/', $json);
    }

    /** Everything base.php needs for a page's <head>, or null if the page has no entry. */
    public static function page(string $slug): ?array
    {
        $page = self::pages()[$slug] ?? null;
        if (!$page) {
            return null;
        }
        $origin = self::origin();
        $brand = self::brand();
        return [
            'title' => $page['title'],
            'description' => $page['description'],
            'canonical' => $origin . self::path($slug),
            'site_name' => $brand['name'],
            'image' => $origin . $brand['og_image'],
            'image_alt' => $brand['image_alt'],
            'type' => 'website',
            'locale' => $brand['locale'],
            'jsonld' => [self::jsonld($origin, $slug, $page)],
            'page_name' => $page['name'] ?? '',
            'faq' => $page['faq'] ?? null,
            'faq_groups' => $page['faq_groups'] ?? null,
        ];
    }

    private static function jsonld(string $origin, string $slug, array $page): string
    {
        $brand = self::brand();
        $orgId = $origin . '/#organization';
        $siteId = $origin . '/#website';
        $url = $origin . self::path($slug);
        $graph = [
            [
                '@type' => 'Organization', '@id' => $orgId, 'name' => $brand['name'], 'url' => $origin . '/',
                'logo' => $origin . $brand['logo'], 'email' => $brand['email'],
                'contactPoint' => [[
                    '@type' => 'ContactPoint', 'contactType' => 'sales', 'telephone' => $brand['telephone'],
                    'email' => $brand['email'], 'areaServed' => 'IN', 'availableLanguage' => ['en', 'hi'],
                ]],
                'legalName' => $brand['legal_name'], 'foundingDate' => $brand['founding_year'],
            ],
            [
                '@type' => 'WebSite', '@id' => $siteId, 'name' => $brand['name'], 'url' => $origin . '/',
                'publisher' => ['@id' => $orgId], 'inLanguage' => $brand['language'],
            ],
            [
                '@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url, 'name' => $page['title'],
                'description' => $page['description'], 'isPartOf' => ['@id' => $siteId], 'about' => ['@id' => $orgId],
                'inLanguage' => $brand['language'], 'primaryImageOfPage' => $origin . $brand['og_image'],
            ],
        ];
        $modified = self::modified($slug);
        if ($modified) {
            $graph[2]['dateModified'] = $modified;
        }
        if (!empty($page['product'])) {
            $app = [
                '@type' => 'SoftwareApplication',
                'name' => $slug === 'home' ? $brand['name'] : $brand['name'] . ' ' . $page['name'],
                'applicationCategory' => $brand['app_category'], 'operatingSystem' => 'Web browser',
                'url' => $url, 'description' => $page['description'], 'publisher' => ['@id' => $orgId],
            ];
            if (!empty($page['features'])) {
                $app['featureList'] = $page['features'];
            }
            $graph[] = $app;
        }
        if (!empty($page['faq'])) {
            $graph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($qa) => [
                    '@type' => 'Question', 'name' => $qa[0],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]],
                ], $page['faq']),
            ];
        }
        if ($slug !== 'home') {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $origin . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $page['name'], 'item' => $url],
                ],
            ];
        }
        return self::json($graph);
    }

    /** When a page's template last changed (YYYY-MM-DD). */
    public static function modified(string $slug): ?string
    {
        $file = PAGES_DIR . '/' . $slug . '.php';
        return is_file($file) ? date('Y-m-d', filemtime($file)) : null;
    }

    /** /blog, /blog?category=X and /blog?page=N each have their own canonical URL. */
    public static function blogList(string $category, int $page): ?array
    {
        $seo = self::page('blog');
        if (!$seo) {
            return null;
        }
        $brand = $seo['site_name'];
        if ($category !== '') {
            $seo['title'] = "$category – Blog | $brand";
            $seo['description'] = 'Articles about ' . mb_strtolower($category) . " from the $brand blog: practical advice on "
                . self::brand()['blog_topic'] . '.';
        }
        if ($page > 1) {
            $seo['title'] = str_replace(" | $brand", " – Page $page | $brand", $seo['title']);
        }
        $params = array_filter(['category' => $category, 'page' => $page > 1 ? $page : null]);
        $seo['canonical'] .= $params ? '?' . http_build_query($params) : '';
        return $seo;
    }

    /** One article: its own title and description, og:type=article and BlogPosting data. */
    public static function blogPost(array $post): array
    {
        $origin = self::origin();
        $brand = self::brand();
        $url = "$origin/blog/{$post['slug']}";
        $image = $post['image'] ?: $origin . $brand['og_image'];
        $description = trim(preg_replace('/\s+/', ' ', $post['seo_description'] ?? '' ?: $post['summary']));
        if (mb_strlen($description) > 158) {
            $description = preg_replace('/\s+\S*$/u', '', mb_substr($description, 0, 155)) . '…';
        }
        $title = mb_strlen($post['title']) > 50 ? $post['title'] : "{$post['title']} | {$brand['name']}";
        $keywords = array_values(array_filter(array_map('trim', explode(',', (string) ($post['seo_keywords'] ?? '')))));

        $org = ['@type' => 'Organization', '@id' => "$origin/#organization", 'name' => $brand['name'],
                'url' => "$origin/", 'logo' => $origin . $brand['logo']];
        $article = [
            '@type' => 'BlogPosting', '@id' => "$url#article", 'headline' => mb_substr($post['title'], 0, 110),
            'description' => $description, 'url' => $url, 'mainEntityOfPage' => $url,
            'articleSection' => $post['category'], 'inLanguage' => $brand['language'],
            'author' => ['@id' => $org['@id']], 'publisher' => ['@id' => $org['@id']], 'image' => $image,
        ];
        if ($keywords) {
            $article['keywords'] = implode(', ', $keywords);
        }
        if ($post['date_iso']) {
            $article['datePublished'] = $post['date_iso'];
            $article['dateModified'] = $post['updated_iso'] ?: $post['date_iso'];
        }
        $crumbs = ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => "$origin/"],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => "$origin/blog"],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => $url],
        ]];
        return [
            'title' => $title, 'description' => $description, 'canonical' => $url, 'site_name' => $brand['name'],
            'image' => $image, 'image_custom' => (bool) $post['image'], 'type' => 'article',
            'locale' => $brand['locale'], 'jsonld' => [self::json([$org, $article, $crumbs])],
            'published' => $post['date_iso'], 'modified' => $post['updated_iso'],
            'section' => $post['category'], 'keywords' => $keywords,
        ];
    }

    public static function robots(): string
    {
        $origin = self::origin();
        $rules = array_merge(['Allow: /'], array_map(fn ($p) => "Disallow: $p", self::data()['robots_disallow']));
        $lines = array_merge(['User-agent: *'], $rules, ['', '# AI assistants and AI search are welcome to read and cite this site.']);
        foreach (self::data()['ai_crawlers'] as $bot) {
            $lines[] = "User-agent: $bot";
        }
        $lines = array_merge($lines, $rules, ['', "Sitemap: $origin/sitemap.xml", '']);
        return implode("\n", $lines);
    }

    /**
     * /llms.txt: the site described in plain Markdown for AI assistants
     * (llmstxt.org layout). $full (/llms-full.txt) adds features and FAQs.
     */
    public static function llms(bool $full = false): string
    {
        $brand = self::brand();
        $origin = self::origin();
        $link = fn ($slug, $p) => "- [{$p['name']}]($origin" . self::path($slug) . "): {$p['description']}";
        $rest = array_diff_key(self::pages(), ['home' => 1]);
        $products = array_filter($rest, fn ($p) => !empty($p['product']));
        $useCases = array_filter($rest, fn ($slug) => strpos($slug, 'use-cases/') === 0, ARRAY_FILTER_USE_KEY);
        $groups = [
            'Products' => $products,
            'Who it is for' => $useCases,
            'About the site' => array_diff_key($rest, $products, $useCases),
        ];
        $out = ["# {$brand['name']}", '', "> {$brand['description']}", '',
            "{$brand['name']} is online exam and assessment software for {$brand['audience']}. Tests are built from "
            . "the organisation's own question bank, taken in a web browser on a phone, tablet or computer with nothing "
            . 'to install, and objective questions are marked automatically.',
            '', "- Contact: {$brand['email']}, phone/WhatsApp {$brand['telephone']}.", "- Plans and free trial: $origin/pricing", ''];
        foreach ($groups as $label => $group) {
            if ($group) {
                $out = array_merge($out, ["## $label", ''], array_map($link, array_keys($group), $group), ['']);
            }
        }
        if ($full) {
            $out = array_merge($out, ['## Page details', '']);
            foreach (self::pages() as $slug => $p) {
                if (empty($p['features']) && empty($p['faq'])) {
                    continue;
                }
                $out = array_merge($out, ["### {$p['name']}", '', $p['description'], '', "Link: $origin" . self::path($slug), '']);
                if (!empty($p['features'])) {
                    $out = array_merge($out, ['Features:', ''], array_map(fn ($f) => "- $f", $p['features']), ['']);
                }
                foreach ($p['faq'] ?? [] as [$q, $a]) {
                    $out = array_merge($out, ["**$q**", '', $a, '']);
                }
            }
        }
        return implode("\n", $out) . "\n";
    }

    public static function sitemap(array $posts): string
    {
        $origin = self::origin();
        $out = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'];
        foreach (self::pages() as $slug => $page) {
            $out[] = '  <url>';
            $out[] = '    <loc>' . e($origin . self::path($slug)) . '</loc>';
            if ($modified = self::modified($slug)) {
                $out[] = "    <lastmod>$modified</lastmod>";
            }
            $out[] = '    <changefreq>' . ($page['changefreq'] ?? 'monthly') . '</changefreq>';
            $out[] = '    <priority>' . ($page['priority'] ?? '0.5') . '</priority>';
            $out[] = '  </url>';
        }
        foreach ($posts as $post) {
            $out[] = '  <url>';
            $out[] = '    <loc>' . e("$origin/blog/{$post['slug']}") . '</loc>';
            if ($post['updated_iso']) {
                $out[] = "    <lastmod>{$post['updated_iso']}</lastmod>";
            }
            $out[] = '    <changefreq>monthly</changefreq>';
            $out[] = '    <priority>0.6</priority>';
            $out[] = '  </url>';
        }
        $out[] = '</urlset>';
        return implode("\n", $out) . "\n";
    }
}


/** Reads JSON from the API server (API_URL). Returns null when it can't. */
class Api
{
    public static function get(string $path, array $query = []): ?array
    {
        $query = array_filter($query, fn ($v) => $v !== null && $v !== '');
        $url = API_URL . $path . ($query ? '?' . http_build_query($query) : '');
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => API_TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $body = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        if ($body === false || $status >= 400) {
            error_log("API GET $url failed: " . ($error ?: "HTTP $status"));
            return null;
        }
        $data = json_decode($body, true);
        return is_array($data) ? $data : null;
    }
}


/** Blog posts from the API (GET /api/blog), prepared for the templates. */
class Blog
{
    /** @return array{0: array, 1: int} posts of one page, and the total */
    public static function list(int $page, string $category = '', int $limit = BLOG_PAGE_SIZE): array
    {
        $res = Api::get('/api/blog/', ['page' => $page, 'limit' => $limit, 'category' => $category, 'site' => SITE_HOST]);
        $posts = array_map([self::class, 'forPage'], $res['results'] ?? []);
        return [$posts, (int) ($res['total'] ?? 0)];
    }

    public static function categories(): array
    {
        return Api::get('/api/blog/categories', ['site' => SITE_HOST])['categories'] ?? [];
    }

    public static function find(string $slug): ?array
    {
        $res = Api::get('/api/blog/' . rawurlencode($slug), ['site' => SITE_HOST]);
        return !empty($res['status']) && !empty($res['results']) ? self::forPage($res['results']) : null;
    }

    /** Same-category posts first, topped up with the latest others. */
    public static function related(array $post, int $limit = 3): array
    {
        [$same] = self::list(1, $post['category'], $limit + 1);
        [$latest] = self::list(1, '', $limit + 1 + $limit);
        $out = [];
        foreach (array_merge($same, $latest) as $p) {
            if ($p['slug'] !== $post['slug'] && !isset($out[$p['slug']])) {
                $out[$p['slug']] = $p;
            }
        }
        return array_slice(array_values($out), 0, $limit);
    }

    /** Every post, for sitemap.xml. */
    public static function all(): array
    {
        $all = [];
        for ($page = 1; $page <= 20; $page++) {
            [$posts, $total] = self::list($page, '', 50);
            $all = array_merge($all, $posts);
            if (!$posts || count($all) >= $total) {
                break;
            }
        }
        return $all;
    }

    /** Adds display fields: dates, reading time, plain-text summary and a cover colour. */
    public static function forPage(array $post): array
    {
        $created = self::date($post['created_at'] ?? null);
        $updated = self::date($post['updated_at'] ?? null) ?: $created;
        $content = (string) ($post['content'] ?? '');
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(preg_replace('/<[^>]+>/', ' ', $content), ENT_QUOTES, 'UTF-8')));
        $category = $post['category'] ?? '' ?: 'General';
        $image = $post['image'] ?? '';
        if ($image && $image[0] === '/' && substr($image, 0, 2) !== '//') {
            $image = API_URL . $image;   // uploads are served by the API server
        }
        $cover = 0;
        foreach (preg_split('//u', $category, -1, PREG_SPLIT_NO_EMPTY) as $ch) {
            $cover += mb_ord($ch);
        }
        return array_merge($post, [
            'category' => $category,
            'image' => $image,
            'summary' => trim(mb_substr(($post['excerpt'] ?? '') ?: $text, 0, 300)),
            'date_display' => $created ? $created->format('d M Y') : '',
            'date_iso' => $created ? $created->format('Y-m-d') : null,
            'updated_iso' => $updated ? $updated->format('Y-m-d') : null,
            'reading_minutes' => max(1, (int) ceil(str_word_count($text) / 200)),
            'cover' => $cover % 6,
            'content_html' => self::sanitize($content),
        ]);
    }

    private static function date($value): ?DateTimeImmutable
    {
        if (is_array($value)) {
            $value = $value['$date'] ?? null;
        }
        if (!is_string($value) || $value === '') {
            return null;
        }
        try {
            return new DateTimeImmutable($value);
        } catch (Exception $err) {
            return null;
        }
    }

    /** Post bodies are HTML from the admin editor: strip anything that could run code. */
    public static function sanitize(string $html): string
    {
        $html = preg_replace('#<(script|style|iframe|object|embed|form)\b[^>]*>.*?</\1\s*>#is', '', $html);
        $html = preg_replace('#<(script|style|iframe|object|embed|form|link|meta)\b[^>]*/?>#i', '', $html);
        $html = preg_replace('#\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $html);
        return preg_replace('#(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2#i', '$1="#"', $html);
    }
}


/** The site's pages (each route below calls one of these). */
class Site
{
    public static function home(): void
    {
        self::page('home');
    }

    /** pages/<slug>.php with its SEO entry from data/seo.php. */
    public static function page(string $slug): void
    {
        if (!is_file(PAGES_DIR . "/$slug.php")) {
            self::notFound();
            return;
        }
        Response::send(View::render("pages/$slug", ['seo' => Seo::page($slug)]));
    }

    public static function useCase(Request $request, string $slug): void
    {
        self::page("use-cases/$slug");
    }

    public static function blog(Request $request): void
    {
        $page = max(1, (int) $request->get('page', '1'));
        $category = (string) $request->get('category', '');
        [$posts, $total] = Blog::list($page, $category);
        $totalPages = max(1, (int) ceil($total / BLOG_PAGE_SIZE));
        if ($page > $totalPages && $total) {
            self::notFound();
            return;
        }
        $blogUrl = function (int $p) use ($category): string {
            $params = array_filter(['category' => $category, 'page' => $p > 1 ? $p : null]);
            return '/blog' . ($params ? '?' . http_build_query($params) : '');
        };
        Response::send(View::render('pages/blog', [
            'blog_url' => $blogUrl,
            'posts' => $posts,
            'total' => $total,
            'page' => $page,
            'total_pages' => $totalPages,
            'category' => $category,
            'categories' => Blog::categories(),
            'seo' => Seo::blogList($category, $page),
        ]));
    }

    public static function blogPost(Request $request, string $slug): void
    {
        $post = Blog::find($slug);
        if (!$post) {
            self::notFound();
            return;
        }
        Response::send(View::render('blog_post', [
            'post' => $post,
            'related' => Blog::related($post),
            'seo' => Seo::blogPost($post),
        ]));
    }

    public static function robots(): void
    {
        Response::send(Seo::robots(), 200, 'text/plain');
    }

    public static function llms(): void
    {
        Response::send(Seo::llms(), 200, 'text/markdown');
    }

    public static function llmsFull(): void
    {
        Response::send(Seo::llms(true), 200, 'text/markdown');
    }

    public static function sitemap(): void
    {
        Response::send(Seo::sitemap(Blog::all()), 200, 'application/xml');
    }

    public static function notFound(): void
    {
        Response::send(View::render('404'), 404);
    }
}


/* ======================================================================
 * 3. Routes
 * ==================================================================== */

$router = new Router();

$router->get('/', [Site::class, 'home']);

// Product
$router->page('/online-exam-software', 'online-exam-software');
$router->page('/online-test-panel', 'online-test-panel');
$router->page('/ai-proctoring', 'ai-proctoring');
$router->page('/question-bank', 'question-bank');
$router->page('/live-exams', 'live-exams');
$router->page('/analytics', 'analytics');
$router->page('/certificates', 'certificates');
$router->page('/features', 'features');
$router->page('/services', 'services');
$router->page('/products', 'products');
$router->page('/pricing', 'pricing');
$router->page('/qrcode', 'qrcode');
$router->page('/question-qr-codes', 'question-qr-codes');
$router->page('/lms-software', 'lms-software');
$router->page('/online-learning', 'online-learning');
$router->page('/teaching-app', 'teaching-app');
$router->page('/test-library', 'test-library');

// Assessments
$router->page('/psychometric', 'psychometric');
$router->page('/aptitude-tests', 'aptitude-tests');
$router->page('/technical-assessment', 'technical-assessment');
$router->page('/recruitment-assessment', 'recruitment-assessment');
$router->page('/remote-work-assessment', 'remote-work-assessment');
$router->page('/skill-based-assessments', 'skill-based-assessments');
$router->page('/talent-assessment-platform', 'talent-assessment-platform');
$router->page('/employee-training', 'employee-training');

// Company
$router->page('/about', 'about');
$router->page('/case-studies', 'case-studies');
$router->page('/gallery', 'gallery');
$router->page('/contact', 'contact');
$router->page('/help', 'help');
$router->page('/faqs', 'faqs');
$router->page('/privacy-policy', 'privacy-policy');
$router->page('/terms', 'terms');

// Use cases: /use-cases/coaching, /use-cases/schools, ... (pages/use-cases/<slug>.php)
$router->get('/use-cases/{slug}', [Site::class, 'useCase']);

// Blog (posts come from the API)
$router->get('/blog', [Site::class, 'blog']);
$router->get('/blog/{slug}', [Site::class, 'blogPost']);

// For search engines
$router->get('/robots.txt', [Site::class, 'robots']);
$router->get('/sitemap.xml', [Site::class, 'sitemap']);

// For AI assistants (ChatGPT, Claude, Gemini, ...): the site in plain Markdown
$router->get('/llms.txt', [Site::class, 'llms']);
$router->get('/llms-full.txt', [Site::class, 'llmsFull']);

// Old or duplicate URLs, moved permanently to one page (data/seo.php "redirects").
foreach (Seo::redirects() as $from => $to) {
    $router->redirect("/$from", $to);
}

$router->fallback([Site::class, 'notFound']);

try {
    $router->dispatch(new Request());
} catch (Throwable $err) {
    error_log((string) $err);
    Response::send(APP_DEBUG ? '<pre>' . e((string) $err) . '</pre>' : 'Something went wrong. Please try again.', 500);
}
