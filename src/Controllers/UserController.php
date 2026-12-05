<?php

namespace App\Controllers;

use App\Models\UserModel;

final class UserController
{
	private ?UserModel $model = null;

	public function __construct(private ?string $rawBody = null, ?UserModel $model = null)
	{
		$this->model = $model;
	}

	public function get(string $id): void
	{
		if (!$this->checkMethod('GET')) {
			return;
		}

		$user = $this->model()->get($id);

		if (empty($user)) {
			$this->respond(404, [
				'success' => false,
				'message' => 'User Not Found',
			]);

			return;
		}

		$this->respond(200, [
			'success' => true,
			'message' => 'User Found',
			'data' => $user,
		]);
	}

	public function create(): void
	{
		if (!$this->checkMethod('POST')) {
			return;
		}

		$data = $this->body();

		$missing = $this->validate($data, ['user_name', 'user_email', 'user_phone']);
		if ($missing !== null) {
			$this->respond(422, [
				'success' => false,
				'message' => "Missing field: {$missing}",
			]);

			return;
		}

		if (!$this->validEmail($data['user_email'])) {
			$this->respond(422, [
				'success' => false,
				'message' => 'Invalid email',
			]);

			return;
		}

		$id = $this->model()->create(
			(string) $data['user_name'],
			(string) $data['user_email'],
			(string) $data['user_phone'],
		);

		if ($id === null) {
			$this->respond(500, [
				'success' => false,
				'message' => 'Could Not Create User',
			]);

			return;
		}

		$this->respond(201, [
			'success' => true,
			'message' => 'User Created',
			'data' => [
				'user_id' => $id,
			],
		]);
	}

	public function update(string $id): void
	{
		if (!$this->checkMethod('PUT')) {
			return;
		}

		$data = $this->body();

		$missing = $this->validate($data, ['user_name', 'user_email', 'user_phone']);
		if ($missing !== null) {
			$this->respond(422, [
				'success' => false,
				'message' => "Missing field: {$missing}",
			]);

			return;
		}

		if (!$this->validEmail($data['user_email'])) {
			$this->respond(422, [
				'success' => false,
				'message' => 'Invalid email',
			]);

			return;
		}

		if (empty($this->model()->get($id))) {
			$this->respond(404, [
				'success' => false,
				'message' => 'User Not Found',
			]);

			return;
		}

		$this->model()->update(
			$id,
			(string) $data['user_name'],
			(string) $data['user_email'],
			(string) $data['user_phone'],
		);

		$this->respond(200, [
			'success' => true,
			'message' => 'User Updated',
			'data' => [
				'user_id' => $id,
			],
		]);
	}

	public function delete(string $id): void
	{
		if (!$this->checkMethod('DELETE')) {
			return;
		}

		$deleted = $this->model()->delete($id);

		if (!$deleted) {
			$this->respond(404, [
				'success' => false,
				'message' => 'User Not Found',
			]);

			return;
		}

		$this->respond(200, [
			'success' => true,
			'message' => 'User Deleted',
			'data' => [
				'user_id' => $id,
			],
		]);
	}

	public static function __callStatic($name, $arguments)
	{
		return (new static())->$name(...$arguments);
	}

	private function checkMethod(string $method): bool
	{
		if (($_SERVER['REQUEST_METHOD'] ?? '') !== $method) {
			$this->respond(405, [
				'success' => false,
				'message' => 'Wrong Method',
			]);

			return false;
		}

		return true;
	}

	private function model(): UserModel
	{
		return $this->model ??= new UserModel();
	}

	private function body(): array
	{
		$raw = $this->rawBody ?? file_get_contents('php://input');
		$data = json_decode($raw ?: '', true);

		return is_array($data) ? $data : [];
	}

	private function validate(array $data, array $fields): ?string
	{
		foreach ($fields as $field) {
			if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
				return $field;
			}
		}

		return null;
	}

	private function validEmail(string $email): bool
	{
		return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
	}

	private function respond(int $status, array $payload): void
	{
		http_response_code($status);
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($payload);
	}
}

