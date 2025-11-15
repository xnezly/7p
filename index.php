<?php

use DI\Container;
use Slim\Factory\AppFactory;
use Slim\Views\PhpRenderer;
use Src\Controllers\CartController;
use Src\Controllers\HomeController;
use Src\Controllers\LoginController;
use Src\Controllers\RegisterController;

require __DIR__ . '/vendor/autoload.php';

$container = new Container();
AppFactory::setContainer($container);
$app = AppFactory::create();

session_start();

$container->set(PhpRenderer::class, function () use ($container) {
    return new PhpRenderer(__DIR__ . '/templates');
});

ORM::configure('mysql:host=database;dbname=docker');
ORM::configure('username', 'root');
ORM::configure('password', 'tiger');

$app->get('/login', [LoginController::class, 'loginPage']);
$app->get('/register', [RegisterController::class, 'registerPage']);
$app->post('/auth/login', [LoginController::class, 'login']);
$app->post('/auth/register', [RegisterController::class, 'register']);
$app->get('/logout', [HomeController::class, 'logout']);

$app->get('/products', [HomeController::class, 'index']);
$app->post('/cart/add', [CartController::class, 'add']);
$app->post('/cart/minus', [CartController::class, 'minus']);
$app->get('/cart/{cartId}', [HomeController::class, 'cart']);
$app->get('/products/{id}', [HomeController::class, 'show']);

$app->run();
