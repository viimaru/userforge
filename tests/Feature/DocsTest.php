<?php

use App\Controllers\DocsController;
use App\Routes\Routes;
use App\Utils\Http\Router;

it('serves a valid openapi spec', function () {
	ob_start();
	(new DocsController())->json();
	$output = (string) ob_get_clean();

	$spec = json_decode($output, true);

	expect($spec)->toBeArray();
	expect($spec['openapi'])->toBeString();
	expect($spec['info']['title'])->toBe('UserForge API');
	expect($spec['paths'])->toHaveKeys(['/users', '/users/{id}']);
	expect($spec['components']['schemas'])->toHaveKeys(['User', 'Error']);
});

it('serves the swagger ui page', function () {
	ob_start();
	(new DocsController())->ui();
	$output = (string) ob_get_clean();

	expect($output)->toContain('swagger-ui')
		->toContain('/openapi.json');
});

it('registers the documentation routes', function () {
	$router = Routes::register(new Router());

	ob_start();
	$router->dispatch('GET', '/openapi.json');
	$json = (string) ob_get_clean();

	expect(json_decode($json, true)['openapi'])->toBeString();

	ob_start();
	$router->dispatch('GET', '/');
	$html = (string) ob_get_clean();

	expect($html)->toContain('swagger-ui');
});

