<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Variables and functions every psofts template can use (Theme_view loads this file).
 * Data lives in data/catalog.php (tools) and data/seo.php (brand).
 */
if (!function_exists('psofts_tool')) {
    function psofts_catalog(): array
    {
        static $c = null;
        return $c ??= require __DIR__ . '/data/catalog.php';
    }

    /** One tool by slug, or null. */
    function psofts_tool(?string $slug): ?array
    {
        foreach (psofts_catalog()['TOOLS'] as $t) {
            if ($t['slug'] === $slug) {
                return $t;
            }
        }
        return null;
    }

    /** Other tools to suggest on a tool page: same category first, then free tools. */
    function psofts_related(?string $slug, int $limit = 3): array
    {
        $tools = psofts_catalog()['TOOLS'];
        $me = psofts_tool($slug);
        if (!$me) {
            return array_slice($tools, 0, $limit);
        }
        $same = $rest = [];
        foreach ($tools as $t) {
            if ($t['slug'] === $slug) {
                continue;
            }
            if ($t['category'] === $me['category']) {
                $same[] = $t;
            } else {
                $rest[] = $t;
            }
        }
        usort($rest, static fn($a, $b) => (int) !$a['free'] <=> (int) !$b['free']);
        return array_slice(array_merge($same, $rest), 0, $limit);
    }
}

$cat = psofts_catalog();
$seo = require __DIR__ . '/data/seo.php';

return [
    'brands'            => ['psofts' => $seo['brand']],
    'psofts_tools'      => $cat['TOOLS'],
    'psofts_categories' => $cat['CATEGORIES'],
    'psofts_pro'        => $cat['PRO'],
    'request'           => ['url' => ['path' => '/' . trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/')]],
];
