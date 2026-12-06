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

// Template per full domain (port and leading "www." are ignored).
//   exam.com        -> exact match
//   exam.marster.com -> exact match; if not listed, falls back to marster.com, then com
$config['themes'] = array(
	'localhost'        => 'template02',
	'examrankers.com'  => 'template01',
	'tools.examrankers.com' => 'template02',
	'psofts.com'       => 'template02',
	'exam.com'         => 'template02',
	'exam.marster.com' => 'template02',
	'domain.com'       => 'template01',
);

// Used when the host matches nothing above.
$config['default_theme'] = 'template01';

// Which site's blog posts the API returns for each template (the API looks them up by domain).
$config['blog_sites'] = array(
	'template01' => 'examrankers.com',
	'template02' => 'psofts.com',
);
