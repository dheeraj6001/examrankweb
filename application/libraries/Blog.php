<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Blog posts from the API, prepared for the templates: by API key (GET /api/blogs)
    when the domain has a key in config users, else by site name (GET /api/blog). */
class Blog
{
    /** Site whose posts each template shows on a domain without an API key. */
    private const SITES = ['template01' => 'examrankers.com', 'template02' => 'psofts.com'];

    /** Whether the active template has a blog page. */
    public static function enabled(): bool
    {
        return is_file(VIEWPATH . 'templates/' . get_instance()->config->item('active_theme') . '/pages/blog.php');
    }

    private static function site(): string
    {
        return self::SITES[get_instance()->config->item('active_theme')] ?? SITE_HOST;
    }

    private static function usesKey(): bool
    {
        return (bool) get_instance()->config->item('active_key');
    }

    /** The key goes in a header, so it never reaches the visitor or the error log. */
    private static function byKey(string $path, array $query = []): ?array
    {
        return Site_api::get('/api/blogs' . $path, $query, ['X-API-Key: ' . get_instance()->config->item('active_key')]);
    }

    /** Keyed posts have ready dates and reading time under other names. */
    private static function fromKey(array $post): array
    {
        $out = self::forPage($post + ['created_at' => $post['date'] ?? null, 'updated_at' => $post['updated'] ?? null]);
        $out['reading_minutes'] = $post['reading_minutes'] ?? $out['reading_minutes'];
        return $out;
    }

    /** @return array{0: array, 1: int} posts of one page, and the total */
    public static function list(int $page, string $category = '', int $limit = BLOG_PAGE_SIZE): array
    {
        if (self::usesKey()) {
            $res = self::byKey('/posts', ['page' => $page, 'limit' => $limit, 'category' => $category]);
            return [array_map([self::class, 'fromKey'], $res['results'] ?? []), (int) ($res['total'] ?? 0)];
        }
        $res = Site_api::get('/api/blog/', ['page' => $page, 'limit' => $limit, 'category' => $category, 'site' => self::site()]);
        $posts = array_map([self::class, 'forPage'], $res['results'] ?? []);
        return [$posts, (int) ($res['total'] ?? 0)];
    }

    public static function categories(): array
    {
        if (self::usesKey()) {
            return self::byKey('/categories')['results'] ?? [];
        }
        return Site_api::get('/api/blog/categories', ['site' => self::site()])['categories'] ?? [];
    }

    public static function find(string $slug): ?array
    {
        if (self::usesKey()) {
            $res = self::byKey('/posts/' . rawurlencode($slug));
            return !empty($res['result']) ? self::fromKey($res['result']) : null;
        }
        $res = Site_api::get('/api/blog/' . rawurlencode($slug), ['site' => self::site()]);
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

    /**
     * Gives every <h2> an id so a contents list can link to it.
     * @return array{0: string, 1: array<string, string>} the HTML, and id => heading text
     */
    public static function contents(string $html): array
    {
        $toc = [];
        $html = preg_replace_callback('#<h2\b([^>]*)>(.*?)</h2>#is', function ($m) use (&$toc) {
            $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($m[2]), ENT_QUOTES, 'UTF-8')));
            if ($text === '') {
                return $m[0];
            }
            $base = trim(preg_replace('/[^\p{L}\p{M}\p{N}]+/u', '-', mb_strtolower($text)), '-') ?: 'section';
            for ($id = $base, $n = 2; isset($toc[$id]); $n++) {
                $id = "$base-$n";
            }
            $toc[$id] = $text;
            $attrs = preg_replace('#\sid\s*=\s*("[^"]*"|\'[^\']*\'|\S+)#i', '', $m[1]);
            return '<h2 id="' . e($id) . '"' . $attrs . '>' . $m[2] . '</h2>';
        }, $html) ?? $html;
        return [$html, $toc];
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
