<?php

use App\Config\Database;
use App\Config\Migrations;
use App\Routes\Routes;
use App\Utils\Http\Router;

require __DIR__ . '/../vendor/autoload.php';

Migrations::run(new Database());

$router = Routes::register(new Router());
$router->dispatch(
	$_SERVER['REQUEST_METHOD'] ?? 'GET',
	$_SERVER['REQUEST_URI'] ?? '/',
);

