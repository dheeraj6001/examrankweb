<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| The URL decides the page:
|   /              -> templates/<theme>/pages/home.php
|   /about         -> templates/<theme>/pages/about.php
|   /use-cases/cbt -> templates/<theme>/pages/use-cases/cbt.php
| Missing page = the theme's 404.php.
|
| Special URLs and your own controllers go ABOVE the catch-all "(:any)".
*/
$route['default_controller'] = 'pages';

$route['blog']             = 'pages/blog';
$route['blog/(:segment)']  = 'pages/post/$1';
$route['robots.txt']       = 'pages/robots';
$route['sitemap.xml']      = 'pages/sitemap';
$route['llms.txt']         = 'pages/llms';
$route['llms-full.txt']    = 'pages/llms_full';

$route['(:any)'] = 'pages/show/$1';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
