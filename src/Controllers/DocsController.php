<?php

namespace App\Controllers;

use OpenApi\Builder;

final class DocsController
{
	public function json(): void
	{
		$result = (new Builder())
			->addSource(dirname(__DIR__).'/Views')
			->build();

		http_response_code(200);
		header('Content-Type: application/json; charset=utf-8');
		echo $result->toJson();
	}

	public function ui(): void
	{
		http_response_code(200);
		header('Content-Type: text/html; charset=utf-8');

		echo <<<'HTML'
			<!DOCTYPE html>
			<html lang="en">
			<head>
				<meta charset="utf-8">
				<meta name="viewport" content="width=device-width, initial-scale=1">
				<title>UserForge API - Swagger UI</title>
				<link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
			</head>
			<body>
				<div id="swagger-ui"></div>
				<script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
				<script>
					SwaggerUIBundle({
						url: '/openapi.json',
						dom_id: '#swagger-ui',
						deepLinking: true,
						presets: [SwaggerUIBundle.presets.apis],
					});
				</script>
			</body>
			</html>
			HTML;
	}
}
