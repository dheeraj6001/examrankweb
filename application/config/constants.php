<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Site-wide constants (read by the template engine, SEO and blog libraries).
| Override with environment variables (SetEnv in .htaccess / server settings).
*/
define('APP_ROOT', rtrim(FCPATH, '/\\'));
define('APP_DEBUG', getenv('APP_DEBUG') === '1');

// API server: blog posts are read from it, demo/enquiry forms post to it.
define('API_URL', rtrim(getenv('API_URL') ?: 'https://sea-lion-app-fykn7.ondigitalocean.app', '/'));
define('API_TIMEOUT', 8);

// Institute whose blog posts are shown (the API looks it up by domain).
define('SITE_HOST', getenv('SITE_HOST') ?: 'examrankers.com');

// Canonical address for SEO tags and sitemap. Empty = taken from the request.
define('SITE_URL', rtrim(getenv('SITE_URL') ?: '', '/'));

// Folder the site is served from: "" on a domain root, "/mysite" in a sub-folder.
define('BASE_PATH', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/'));

define('BLOG_PAGE_SIZE', 9);
