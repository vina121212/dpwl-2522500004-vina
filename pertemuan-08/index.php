<?php
session_start();

define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
define('APPPATH', FCPATH . 'application' . DIRECTORY_SEPARATOR);
define('SYSPATH', FCPATH . 'system' . DIRECTORY_SEPARATOR);

require_once APPPATH . 'config/config.php';
require_once APPPATH . 'config/database.php';
require_once APPPATH . 'helpers/url_helper.php';
require_once SYSPATH . 'core/Controller.php';
require_once SYSPATH . 'core/Router.php';

$route = [];
require APPPATH . 'config/routes.php';

<<<<<<< HEAD
$uri = $_SERVER['PATH_INFO'] ?? '';

if ($uri === '') {
    $requestPath = parse_url(
        $_SERVER['REQUEST_URI'] ?? '/',
        PHP_URL_PATH
    ) ?? '/';

    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';

    if (str_starts_with($requestPath, $scriptName)) {
        $uri = substr($requestPath, strlen($scriptName));
    }
}
=======
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
// P6 menghilangkan penulisan index.php pada URL aplikasi
/* $uri = $_SERVER['PATH_INFO'] ?? '';

if ($uri === '') {
    $requestPath = parse_url(
        $_SERVER['REQUEST_URI'] ?? '/',
        PHP_URL_PATH
    ) ?? '/';

    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';

    if (str_starts_with($requestPath, $scriptName)) {
        $uri = substr($requestPath, strlen($scriptName));
    }
} */
<<<<<<< HEAD
=======

// Ambil URI dari parameter query 'route' yang dikirim oleh .htaccess
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
$uri = $_GET['route'] ?? ($_SERVER['PATH_INFO'] ?? '');

$router = new Router($route);
$router->dispatch($uri);