<?php
require_once __DIR__ . '/../app/config/config.php';
require_once app_path('config/database.php');

spl_autoload_register(function (string $class): void {
    $directories = ['core', 'models', 'controllers'];
    foreach ($directories as $dir) {
        $file = app_path($dir . '/' . $class . '.php');
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

Session::start();
Auth::attemptRememberLogin();

$router = new Router();
require app_path('config/routes.php');
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
