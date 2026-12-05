<?php

use App\Config\Database;
use App\Controllers\UserController;
use App\Models\UserModel;

function invokeUserController(string $method, callable $call): array
{
	$_SERVER['REQUEST_METHOD'] = $method;
	http_response_code(200);

	ob_start();
	try {
		$call();
	} finally {
		$output = (string) ob_get_clean();
	}

	return [http_response_code(), json_decode($output, true)];
}

beforeEach(function () {
	$this->dbFile = tempnam(sys_get_temp_dir(), 'userforge_');
	putenv('DB_DSN=sqlite:'.$this->dbFile);

	$db = new Database('sqlite:'.$this->dbFile);
	$db->exec('CREATE TABLE users (
		user_id TEXT PRIMARY KEY,
		user_name TEXT NOT NULL,
		user_email TEXT NOT NULL,
		user_phone TEXT NOT NULL
	)');
});

afterEach(function () {
	putenv('DB_DSN');
	if (isset($this->dbFile) && file_exists($this->dbFile)) {
		unlink($this->dbFile);
	}
});

it('returns 405 when the http method is wrong', function () {
	[$status, $body] = invokeUserController(
		'POST',
		fn () => (new UserController())->get('some-id'),
	);

	expect($status)->toBe(405);
	expect($body['success'])->toBeFalse();
});

it('creates a user from a post body', function () {
	$payload = json_encode([
		'user_name' => 'Jane Doe',
		'user_email' => 'jane@example.com',
		'user_phone' => '555-0100',
	]);

	[$status, $body] = invokeUserController(
		'POST',
		fn () => (new UserController($payload))->create(),
	);

	expect($status)->toBe(201);
	expect($body['success'])->toBeTrue();
	expect($body['data']['user_id'])->toBeString();

	$user = (new UserModel())->get($body['data']['user_id']);
	expect($user)->toMatchArray([
		'user_name' => 'Jane Doe',
		'user_email' => 'jane@example.com',
		'user_phone' => '555-0100',
	]);
});

it('rejects a create request with missing fields', function () {
	$payload = json_encode(['user_name' => 'Jane Doe']);

	[$status, $body] = invokeUserController(
		'POST',
		fn () => (new UserController($payload))->create(),
	);

	expect($status)->toBe(422);
	expect($body['success'])->toBeFalse();
});

it('rejects a create request with an invalid email', function () {
	$payload = json_encode([
		'user_name' => 'Jane Doe',
		'user_email' => 'not-an-email',
		'user_phone' => '555-0100',
	]);

	[$status, $body] = invokeUserController(
		'POST',
		fn () => (new UserController($payload))->create(),
	);

	expect($status)->toBe(422);
	expect($body['message'])->toBe('Invalid email');
});

it('returns a user by id', function () {
	$id = (new UserModel())->create('Jane Doe', 'jane@example.com', '555-0100');

	[$status, $body] = invokeUserController(
		'GET',
		fn () => (new UserController())->get($id),
	);

	expect($status)->toBe(200);
	expect($body['success'])->toBeTrue();
	expect($body['data']['user_id'])->toBe($id);
});

it('returns 404 when the user does not exist', function () {
	[$status, $body] = invokeUserController(
		'GET',
		fn () => (new UserController())->get('missing'),
	);

	expect($status)->toBe(404);
	expect($body['success'])->toBeFalse();
});

it('updates an existing user', function () {
	$id = (new UserModel())->create('Old', 'old@example.com', '1');

	$payload = json_encode([
		'user_name' => 'New',
		'user_email' => 'new@example.com',
		'user_phone' => '2',
	]);

	[$status, $body] = invokeUserController(
		'PUT',
		fn () => (new UserController($payload))->update($id),
	);

	expect($status)->toBe(200);
	expect($body['success'])->toBeTrue();

	$user = (new UserModel())->get($id);
	expect($user)->toMatchArray([
		'user_name' => 'New',
		'user_email' => 'new@example.com',
		'user_phone' => '2',
	]);
});

it('returns 404 when updating a missing user', function () {
	$payload = json_encode([
		'user_name' => 'New',
		'user_email' => 'new@example.com',
		'user_phone' => '2',
	]);

	[$status, $body] = invokeUserController(
		'PUT',
		fn () => (new UserController($payload))->update('missing'),
	);

	expect($status)->toBe(404);
	expect($body['success'])->toBeFalse();
});

it('deletes an existing user', function () {
	$id = (new UserModel())->create('Temp', 'temp@example.com', '1');

	[$status, $body] = invokeUserController(
		'DELETE',
		fn () => (new UserController())->delete($id),
	);

	expect($status)->toBe(200);
	expect($body['success'])->toBeTrue();
	expect((new UserModel())->get($id))->toBe([]);
});

it('returns 404 when deleting a missing user', function () {
	[$status, $body] = invokeUserController(
		'DELETE',
		fn () => (new UserController())->delete('missing'),
	);

	expect($status)->toBe(404);
	expect($body['success'])->toBeFalse();
});
