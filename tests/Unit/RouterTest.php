<?php

use App\Utils\Http\Router;

it('dispatches a static route', function () {
	$router = new Router();
	$called = false;

	$router->add('GET', '/health', function () use (&$called) {
		$called = true;
	});

	ob_start();
	$router->dispatch('GET', '/health');
	ob_end_clean();

	expect($called)->toBeTrue();
});

it('passes route parameters to the handler', function () {
	$router = new Router();
	$captured = null;

	$router->add('GET', '/users/{id}', function (string $id) use (&$captured) {
		$captured = $id;
	});

	ob_start();
	$router->dispatch('GET', '/users/abc-123?foo=bar');
	ob_end_clean();

	expect($captured)->toBe('abc-123');
});

it('returns 404 for unknown routes', function () {
	$router = new Router();

	ob_start();
	$router->dispatch('GET', '/missing');
	$output = (string) ob_get_clean();

	expect(http_response_code())->toBe(404);
	expect(json_decode($output, true))->toMatchArray([
		'success' => false,
		'message' => 'Route Not Found',
	]);
});
