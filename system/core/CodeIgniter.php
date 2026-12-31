<?php
declare(strict_types=1);

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Lightweight CodeIgniter-style core for PHP 7.4 and 8 (tested on 7.4 and 8.3).
 * Frontend-only: routing, controllers, views, config, helpers, models, libraries.
 */
const CI_VERSION = '4.0.0-lite';

if (PHP_VERSION_ID < 70400) {
    exit('This system folder requires PHP 7.4 or newer.');
}

require_once BASEPATH . 'core/Common.php';

if (is_file(APPPATH . 'config/constants.php')) {
    require_once APPPATH . 'config/constants.php';
}

// Optional Composer autoloader
foreach ([FCPATH . 'vendor/autoload.php', APPPATH . 'vendor/autoload.php'] as $autoload) {
    if (is_file($autoload)) {
        require_once $autoload;
    }
}

set_exception_handler('_exception_handler');
set_error_handler(static function (int $no, string $str, string $file, int $line): bool {
    if (! (error_reporting() & $no)) {
        return false;
    }
    throw new ErrorException($str, 0, $no, $file, $line);
});

foreach (['Config', 'URI', 'Router', 'Input', 'Output', 'Controller', 'Model', 'Loader'] as $core) {
    require_once BASEPATH . 'core/' . $core . '.php';
}

$CFG = new CI_Config();
$URI = new CI_URI();
$RTR = new CI_Router($URI);
$OUT = new CI_Output();
$IN  = new CI_Input();

// Optional application extensions: application/core/MY_Controller.php etc.
foreach (glob(APPPATH . 'core/MY_*.php') ?: [] as $extension) {
    require_once $extension;
}

require_once $RTR->controller_file();

$class = $RTR->class;
$class = class_exists($class, false) ? $class : (class_exists(ucfirst($class), false) ? ucfirst($class) : show_404($class));
$method = $RTR->method;

// Methods starting with "_" or inherited from the base controller are never routable.
if (str_starts_with($method, '_') || ! method_exists($class, $method) || ! (new ReflectionMethod($class, $method))->isPublic() || method_exists('CI_Controller', $method)) {
    show_404($class . '/' . $method);
}

$controller = new $class();
$controller->$method(...$RTR->params);

$OUT->_display();
