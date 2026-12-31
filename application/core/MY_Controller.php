<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base for every front-end controller.  class Contact extends MY_Controller { ... }
 * Detects the template from the domain and renders pages inside it.
 */
class MY_Controller extends CI_Controller {

	protected $theme;      // e.g. "template01"
	protected $theme_dir;  // e.g. "templates/template01/"

	public function __construct()
	{
		parent::__construct();

		$site            = $this->detect_site();
		$this->theme     = $site['template'];
		$this->theme_dir = 'templates/' . $this->theme . '/';
		$this->config->set_item('active_theme', $this->theme);
		$this->config->set_item('active_key', $site['key'] ?? '');
	}

	/** This domain's entry in $config['users'] (exact domain, then parent domains), or the default theme. */
	private function detect_site()
	{
		$host  = strtolower(preg_replace('/:\d+$/', '', (string) $this->input->server('HTTP_HOST', '')));
		$host  = preg_replace('/^www\./', '', $host);
		$sites = $this->config->item('users') ?: array();

		$parts = explode('.', $host);
		while ($parts) {
			$site = $sites[implode('.', $parts)] ?? NULL;
			if ($site !== NULL && is_dir(VIEWPATH . 'templates/' . $site['template'])) {
				return $site;
			}
			array_shift($parts);
		}
		return array('template' => $this->config->item('default_theme'));
	}

	/**
	 * Render views/templates/<theme>/pages/<page>.php through the template engine
	 * (Theme_view: $this->layout(), start()/stop(), insert() ... inside the template).
	 * Returns FALSE when the page file does not exist.
	 */
	protected function render_page($page, array $data = array(), $status = 200)
	{
		foreach (explode('/', $page) as $part) {
			if ( ! preg_match('/^[A-Za-z0-9_-]+$/', $part)) {
				return FALSE;
			}
		}
		if ( ! is_file(VIEWPATH . $this->theme_dir . 'pages/' . $page . '.php')) {
			return FALSE;
		}

		$this->send(Theme_view::render('pages/' . $page, $data), $status);
		return TRUE;
	}

	/** Render a template that is not in pages/ (e.g. blog_post, 404). */
	protected function render_template($template, array $data = array(), $status = 200)
	{
		$this->send(Theme_view::render($template, $data), $status);
	}

	protected function send($body, $status = 200, $type = 'text/html')
	{
		$this->output->set_status_header($status)->set_content_type($type)->set_output($body);
	}

	/** 404 page of the active template (404.php), or the plain error page. */
	protected function not_found()
	{
		if (is_file(VIEWPATH . $this->theme_dir . '404.php')) {
			$this->render_template('404', array(), 404);
			return;
		}
		show_404();
	}
}

// Template-engine classes live in application/libraries and load on first use.
spl_autoload_register(function ($class) {
	if (in_array($class, array('Theme_view', 'Seo', 'Site_api', 'Blog'), TRUE)) {
		require_once APPPATH . 'libraries/' . $class . '.php';
	}
});
