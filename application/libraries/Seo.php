<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Titles, descriptions, canonical URLs and structured data (data/seo.php). */
class Seo
{
    private static ?array $data = null;

    private static function data(): array
    {
        if (self::$data === null) {
            $file = VIEWPATH . 'templates/' . get_instance()->config->item('active_theme') . '/data/seo.php';
            self::$data = is_file($file) ? require $file : [];
            self::$data += ['brand' => [], 'pages' => [], 'redirects' => [], 'robots_disallow' => [], 'ai_crawlers' => []];
            if (!Blog::enabled()) {
                unset(self::$data['pages']['blog']);
            }
        }
        return self::$data;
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
        if (SITE_URL !== '') {
            return SITE_URL;
        }
        $host = preg_replace('/^www\./', '', strtolower($_SERVER['HTTP_HOST'] ?? 'localhost'));
        return (is_https() ? 'https' : 'http') . '://' . $host . BASE_PATH;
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
            'keywords' => $page['keywords'] ?? [],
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
            ] + array_filter(['legalName' => $brand['legal_name'] ?? null, 'foundingDate' => $brand['founding_year'] ?? null]),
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
            // psofts: price and the list of tools, from the same catalogue the pages use
            if (isset($brand['currency']) && function_exists('psofts_tool')) {
                $offer = static fn($name, $amount) => ['@type' => 'Offer', 'name' => $name, 'price' => $amount, 'priceCurrency' => $brand['currency'],
                    'url' => $origin . '/pricing', 'availability' => 'https://schema.org/InStock'];
                $tools = psofts_catalog()['TOOLS'];
                $t = psofts_tool($slug);
                if ($slug === 'home') {
                    $app['offers'] = [$offer('Free plan', '0'), $offer('Pro plan (per month)', $brand['pro_price'])];
                    $app['featureList'] = array_column($tools, 'name');
                    $graph[] = ['@type' => 'ItemList', 'name' => $brand['name'] . ' online tools', 'numberOfItems' => count($tools),
                        'itemListElement' => array_map(static fn($x, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $x['name'],
                            'url' => $origin . $x['url'], 'description' => $x['description']], $tools, array_keys($tools))];
                } elseif ($t) {
                    $app['name'] = $brand['name'] . ' ' . $t['name'];
                    $app['offers'] = $offer($t['free'] ? 'Free' : 'Per month', $t['free'] ? '0' : (string) ($t['inr_month'] ?? 0));
                    $app['isAccessibleForFree'] = $t['free'];
                }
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
        $file = VIEWPATH . 'templates/' . get_instance()->config->item('active_theme') . '/pages/' . $slug . '.php';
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
