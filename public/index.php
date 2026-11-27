<?php

require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';

$db = require __DIR__ . '/../config/connection.php';

$router = new Router();
$userModel = new User($db);
$homeController = new HomeController();

$router->add('GET', 'home', [$homeController, 'index']);

$method = $_SERVER['REQUEST_METHOD'];
$route = $_GET['route'] ?? 'home';

if (!is_string($route)) {
    http_response_code(400);
    exit('Некорректный запрос');
}

$router->dispatch($method, $route);