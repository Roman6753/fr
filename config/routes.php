<?php

use App\Controllers\HomeController;
use App\Controllers\UserController;

/** @var \PHPFramework\Application $app */

$app->router->get('/', [HomeController::class, 'index']);
$app->router->get('/register', [UserController::class, 'register']);
$app->router->post('/register', [UserController::class, 'store']);
$app->router->get('/login', [UserController::class, 'login']);

//dump($app->router->getRoutes());
