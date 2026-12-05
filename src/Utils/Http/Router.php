<?php

namespace App\Utils\Http;

final class Router
{
	/** @var array<string, array<string, callable>> */
	private array $routes = [];

	public function add(string $method, string $path, callable $handler): void
	{
		$this->routes[strtoupper($method)][$path] = $handler;
	}

	public function dispatch(string $method, string $path): void
	{
		$path = parse_url($path, PHP_URL_PATH) ?: $path;
		$path = rtrim($path, '/') ?: '/';

		foreach ($this->routes[strtoupper($method)] ?? [] as $route => $handler) {
			$params = $this->match($route, $path);

			if ($params !== null) {
				call_user_func_array($handler, $params);

				return;
			}
		}

		http_response_code(404);
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			'success' => false,
			'message' => 'Route Not Found',
		]);
	}

	private function match(string $route, string $path): ?array
	{
		$route = rtrim($route, '/') ?: '/';

		if ($route === $path) {
			return [];
		}

		$pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $route);

		if (preg_match('#^' . $pattern . '$#', $path, $matches) !== 1) {
			return null;
		}

		return array_values(array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
	}
}

