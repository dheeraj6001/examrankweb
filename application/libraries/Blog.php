<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Blog posts from the API (GET /api/blog), prepared for the templates. */
class Blog
{
    /** Site name the API filters posts by, per template (config blog_sites). */
    private static function site(): string
    {
        $ci = get_instance();
        return ($ci->config->item('blog_sites') ?: [])[$ci->config->item('active_theme')] ?? SITE_HOST;
    }

    /** @return array{0: array, 1: int} posts of one page, and the total */
    public static function list(int $page, string $category = '', int $limit = BLOG_PAGE_SIZE): array
    {
        $res = Site_api::get('/api/blog/', ['page' => $page, 'limit' => $limit, 'category' => $category, 'site' => self::site()]);
        $posts = array_map([self::class, 'forPage'], $res['results'] ?? []);
        return [$posts, (int) ($res['total'] ?? 0)];
    }

    public static function categories(): array
    {
        return Site_api::get('/api/blog/categories', ['site' => self::site()])['categories'] ?? [];
    }

    public static function find(string $slug): ?array
    {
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
