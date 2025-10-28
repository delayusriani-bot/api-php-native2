<?php
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';

$router = new Router();
$userController = new UserController();

// Definisikan route
$router->add('GET', '/api/v1/users', [$userController, 'index']);
$router->add('GET', '/api/v1/users/(\d+)', [$userController, 'show']);

$router->run();
