<?php
// Front controller: every request enters here.

// With `php -S`, let the built-in server send real files (CSS) directly.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

require BASE_PATH . '/core/helpers.php';

spl_autoload_register(function (string $class) {
    foreach (['core', 'app/models', 'app/controllers'] as $dir) {
        $file = BASE_PATH . "/{$dir}/{$class}.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});
require BASE_PATH . '/core/Session.php'; // Session, Auth and Csrf live in one file

Session::start();

$router = new Router();

$router->get('',                         [AppointmentController::class, 'index']);
$router->get('appointments',             [AppointmentController::class, 'index']);
$router->get('appointments/create',      [AppointmentController::class, 'create']);
$router->post('appointments',            [AppointmentController::class, 'store']);
$router->get('appointments/{id}/edit',   [AppointmentController::class, 'edit']);
$router->post('appointments/{id}',       [AppointmentController::class, 'update']);
$router->post('appointments/{id}/delete',[AppointmentController::class, 'delete']);

$router->get('login',  [AuthController::class, 'showLogin']);
$router->post('login', [AuthController::class, 'login']);
$router->post('logout',[AuthController::class, 'logout']);

// Work out the path relative to the base URL (supports sub-folder installs).
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = rtrim(config('base_url'), '/');
if ($base !== '' && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base));
}
$path = preg_replace('#^/index\.php#', '', $path);

$router->dispatch($_SERVER['REQUEST_METHOD'], $path);
