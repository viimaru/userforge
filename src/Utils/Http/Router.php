<?php

namespace App\Utils\HTTP;

final class Router
{
	private $routes = [];

	public function add(string $method, string $path, callable $handler)
	{
		$this->routes[$method][$path] = $handler;
	}

	public function dispatch(string $method, string $path)
	{
		if (isset($this->routes[$method][$path])) {
			call_user_func($this->routes[$method][$path]);
		} else {
			http_response_code(404);
		}
	}
}

