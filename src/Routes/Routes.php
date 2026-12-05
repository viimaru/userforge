<?php

namespace App\Routes;

use App\Controllers\UserController;
use App\Utils\Http\Router;

final class Routes
{
	public static function register(Router $router): Router
	{
		$router->add('POST', '/users', fn () => (new UserController())->create());
		$router->add('GET', '/users/{id}', fn (string $id) => (new UserController())->get($id));
		$router->add('PUT', '/users/{id}', fn (string $id) => (new UserController())->update($id));
		$router->add('DELETE', '/users/{id}', fn (string $id) => (new UserController())->delete($id));

		return $router;
	}
}
