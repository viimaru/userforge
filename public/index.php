<?php

use App\Routes\Routes;
use App\Utils\Http\Router;

require __DIR__ . '/../vendor/autoload.php';

$router = Routes::register(new Router());
$router->dispatch(
	$_SERVER['REQUEST_METHOD'] ?? 'GET',
	$_SERVER['REQUEST_URI'] ?? '/',
);

