<?php

declare(strict_types=1);

$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
        if ($key !== null && $value !== null) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

spl_autoload_register(function (string $class): void {
    $paths = [
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/services/',
        __DIR__ . '/../core/',
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/Validator.php';
require_once __DIR__ . '/../core/CsrfToken.php';
require_once __DIR__ . '/../core/ErrorHandler.php';

ErrorHandler::register();

session_start();

$router = new Router();
$router->get('/', [new CarController(), 'index']);
$router->get('/login', [new AuthController(), 'showLogin']);
$router->post('/login', [new AuthController(), 'login']);
$router->get('/register', [new AuthController(), 'showRegister']);
$router->post('/register', [new AuthController(), 'register']);
$router->get('/logout', [new AuthController(), 'logout']);
$router->get('/car', [new CarController(), 'details']);
$router->post('/reservations/create', [new ReservationController(), 'create']);
$router->get('/reservations', [new ReservationController(), 'index']);
$router->post('/reservations/cancel', [new ReservationController(), 'cancel']);
$router->get('/profile', [new UserController(), 'profile']);

$router->dispatch();
