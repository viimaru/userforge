<?php

use App\Config\Database;
use App\Models\UserModel;

beforeEach(function () {
	$this->db = new Database('sqlite::memory:');
	$this->db->exec('CREATE TABLE users (
		user_id TEXT PRIMARY KEY,
		user_name TEXT NOT NULL,
		user_email TEXT NOT NULL,
		user_phone TEXT NOT NULL
	)');
	$this->model = new UserModel($this->db);
});

it('creates a user with a generated uuid', function () {
	$id = $this->model->create('Jane Doe', 'jane@example.com', '555-0100');

	expect($id)->toBeString()
		->toMatch('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/');

	expect($this->model->get($id))->toBe([
		'user_id' => $id,
		'user_name' => 'Jane Doe',
		'user_email' => 'jane@example.com',
		'user_phone' => '555-0100',
	]);
});

it('returns an empty array when the user does not exist', function () {
	expect($this->model->get('missing'))->toBe([]);
});

it('updates an existing user', function () {
	$id = $this->model->create('Old', 'old@example.com', '1');

	expect($this->model->update($id, 'New', 'new@example.com', '2'))->toBeTrue();

	expect($this->model->get($id))->toMatchArray([
		'user_name' => 'New',
		'user_email' => 'new@example.com',
		'user_phone' => '2',
	]);
});

it('deletes an existing user', function () {
	$id = $this->model->create('Temp', 'temp@example.com', '1');

	expect($this->model->delete($id))->toBeTrue();
	expect($this->model->get($id))->toBe([]);
});

it('returns false when deleting a missing user', function () {
	expect($this->model->delete('missing'))->toBeFalse();
});
