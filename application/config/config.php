<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Leave empty to auto-detect (e.g. http://localhost/mysite/). Set it in production.
$config['base_url'] = '';

// Use '' when mod_rewrite / .htaccess removes index.php from URLs.
$config['index_page'] = '';

// Appended to generated URLs, e.g. '.html'
$config['url_suffix'] = '';

// Characters allowed in URLs (regex character class).
$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';

$config['charset'] = 'UTF-8';

// Logging: 0 = off, 1 = on. Writes to log_path (default application/logs/).
$config['log_threshold'] = 0;
$config['log_path'] = '';

// Used by $this->input->set_cookie()
$config['cookie_prefix']   = '';
$config['cookie_domain']   = '';
$config['cookie_path']     = '/';
$config['cookie_secure']   = FALSE;
$config['cookie_httponly'] = TRUE;
$config['cookie_samesite'] = 'Lax';

// Template and blog API key per full domain (port and leading "www." are ignored).
//   exam.com        -> exact match
//   exam.marster.com -> exact match; if not listed, falls back to marster.com, then com
// The blog shows when the template has pages/blog.php.
// key: blog API key (superadmin > Institutes > API). It decides whose posts are shown, read from
// API_URL. Empty or left out = the template's own blog (Blog::SITES).
$config['users'] = array(
	'psofts.local'          => array('template' => 'template02', 'key' => ''),
	'examrankers.com'       => array('template' => 'template01', 'key' => '47daee51202110251b3623f43a112f3d0a11d52ac569fe9a'),
	'tools.examrankers.com' => array('template' => 'template02', 'key' => ''),
	'psofts.com'            => array('template' => 'template02', 'key' => ''),
	'examrankers.local'     => array('template' => 'template01', 'key' => ''),
	'exam.marster.com'      => array('template' => 'template02', 'key' => ''),
	'domain.com'            => array('template' => 'template01', 'key' => ''),
);


// Used when the host matches nothing above.
$config['default_theme'] = 'template01';
