<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * The URL decides the page:  /about -> templates/<theme>/pages/about.php
 * (and blog, sitemap.xml, robots.txt, llms.txt - see config/routes.php)
 */
class Pages extends MY_Controller {

	public function index()
	{
		$this->page('home');
	}

	public function show(...$segments)
	{
		$slug = implode('/', $segments);
		$this->page($slug === 'home' ? '' : $slug);   // home lives at "/" only
	}

	private function page($slug)
	{
		// old URLs listed in data/seo.php "redirects" move permanently
		$redirects = Seo::redirects();
		if (isset($redirects[$slug])) {
			$to = BASE_PATH . $redirects[$slug];
			$query = $this->input->server('QUERY_STRING', '');
			$this->output->redirect($to . ($query !== '' ? '?' . $query : ''), 301);
		}

		// when the template has an SEO list, only pages in that list exist
		$known = Seo::pages();
		if (($known && ! isset($known[$slug])) || ! $this->render_page($slug, array('seo' => Seo::page($slug)))) {
			$this->not_found();
		}
	}

	public function blog()
	{
		if ( ! Blog::enabled()) {
			return $this->not_found();
		}
		$page     = max(1, (int) $this->input->get('page', 1));
		$category = (string) $this->input->get('category', '');

		list($posts, $total) = Blog::list($page, $category);
		$totalPages = max(1, (int) ceil($total / BLOG_PAGE_SIZE));
		if ($page > $totalPages && $total) {
			return $this->not_found();
		}

		$blogUrl = function (int $p) use ($category): string {
			$params = array_filter(array('category' => $category, 'page' => $p > 1 ? $p : null));
			return '/blog' . ($params ? '?' . http_build_query($params) : '');
		};

		$this->render_page('blog', array(
			'blog_url'    => $blogUrl,
			'posts'       => $posts,
			'total'       => $total,
			'page'        => $page,
			'total_pages' => $totalPages,
			'category'    => $category,
			'categories'  => Blog::categories(),
			'seo'         => Seo::blogList($category, $page),
		));
	}

	public function post($slug = '')
	{
		$post = Blog::enabled() && is_file(VIEWPATH . $this->theme_dir . 'blog_post.php') ? Blog::find($slug) : null;
		if ( ! $post) {
			return $this->not_found();
		}
		$this->render_template('blog_post', array(
			'post'    => $post,
			'related' => Blog::related($post),
			'seo'     => Seo::blogPost($post),
		));
	}

	public function robots()
	{
		$this->send(Seo::robots(), 200, 'text/plain');
	}

	public function sitemap()
	{
		$this->send(Seo::sitemap(Blog::enabled() ? Blog::all() : array()), 200, 'application/xml');
	}

	public function llms()
	{
		$this->send(Seo::llms(), 200, 'text/markdown');
	}

	public function llms_full()
	{
		$this->send(Seo::llms(TRUE), 200, 'text/markdown');
	}
}
