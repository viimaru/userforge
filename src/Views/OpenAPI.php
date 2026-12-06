<?php

namespace App\Views;

use OpenApi\Attributes as OA;

#[OA\Info(
	version: '1.0.0',
	title: 'UserForge API',
	description: 'A user management REST API built from scratch with PHP.',
)]
#[OA\Server(url: '/', description: 'Current server')]
#[OA\Schema(
	schema: 'User',
	type: 'object',
	properties: [
		new OA\Property(property: 'user_id', type: 'string', format: 'uuid', example: '9b2b1b7e-3f5a-4f6e-8c1d-2a3b4c5d6e7f'),
		new OA\Property(property: 'user_name', type: 'string', example: 'Jane Doe'),
		new OA\Property(property: 'user_email', type: 'string', format: 'email', example: 'jane@example.com'),
		new OA\Property(property: 'user_phone', type: 'string', example: '555-0100'),
	],
)]
#[OA\Schema(
	schema: 'Error',
	type: 'object',
	properties: [
		new OA\Property(property: 'success', type: 'boolean', example: false),
		new OA\Property(property: 'message', type: 'string', example: 'User Not Found'),
	],
)]
final class OpenAPI
{
	#[OA\Post(
		path: '/users',
		tags: ['Users'],
		summary: 'Create a user',
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				required: ['user_name', 'user_email', 'user_phone'],
				properties: [
					new OA\Property(property: 'user_name', type: 'string', example: 'Jane Doe'),
					new OA\Property(property: 'user_email', type: 'string', format: 'email', example: 'jane@example.com'),
					new OA\Property(property: 'user_phone', type: 'string', example: '555-0100'),
				],
			),
		),
		responses: [
			new OA\Response(
				response: 201,
				description: 'User created',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'success', type: 'boolean', example: true),
						new OA\Property(property: 'message', type: 'string', example: 'User Created'),
						new OA\Property(
							property: 'data',
							type: 'object',
							properties: [
								new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
							],
						),
					],
				),
			),
			new OA\Response(response: 405, description: 'Wrong method', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
			new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
		],
	)]
	public function create(): void
	{
	}

	#[OA\Get(
		path: '/users/{id}',
		tags: ['Users'],
		summary: 'Get a user by id',
		parameters: [
			new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
		],
		responses: [
			new OA\Response(
				response: 200,
				description: 'User found',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'success', type: 'boolean', example: true),
						new OA\Property(property: 'message', type: 'string', example: 'User Found'),
						new OA\Property(property: 'data', ref: '#/components/schemas/User'),
					],
				),
			),
			new OA\Response(response: 404, description: 'User not found', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
			new OA\Response(response: 405, description: 'Wrong method', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
		],
	)]
	public function get(): void
	{
	}

	#[OA\Put(
		path: '/users/{id}',
		tags: ['Users'],
		summary: 'Update a user',
		parameters: [
			new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
		],
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				required: ['user_name', 'user_email', 'user_phone'],
				properties: [
					new OA\Property(property: 'user_name', type: 'string', example: 'Jane Doe'),
					new OA\Property(property: 'user_email', type: 'string', format: 'email', example: 'jane@example.com'),
					new OA\Property(property: 'user_phone', type: 'string', example: '555-0100'),
				],
			),
		),
		responses: [
			new OA\Response(
				response: 200,
				description: 'User updated',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'success', type: 'boolean', example: true),
						new OA\Property(property: 'message', type: 'string', example: 'User Updated'),
						new OA\Property(
							property: 'data',
							type: 'object',
							properties: [
								new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
							],
						),
					],
				),
			),
			new OA\Response(response: 404, description: 'User not found', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
			new OA\Response(response: 405, description: 'Wrong method', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
			new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
		],
	)]
	public function update(): void
	{
	}

	#[OA\Delete(
		path: '/users/{id}',
		tags: ['Users'],
		summary: 'Delete a user',
		parameters: [
			new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
		],
		responses: [
			new OA\Response(
				response: 200,
				description: 'User deleted',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'success', type: 'boolean', example: true),
						new OA\Property(property: 'message', type: 'string', example: 'User Deleted'),
						new OA\Property(
							property: 'data',
							type: 'object',
							properties: [
								new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
							],
						),
					],
				),
			),
			new OA\Response(response: 404, description: 'User not found', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
			new OA\Response(response: 405, description: 'Wrong method', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
		],
	)]
	public function delete(): void
	{
	}
}
