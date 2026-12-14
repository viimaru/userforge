# UserForge

A small user management REST API built from scratch in plain PHP, without a framework. It uses PDO + SQLite for persistence, a hand-rolled router, and generates OpenAPI documentation with `zircote/swagger-php`, served through Swagger UI.

## Features

- Create, read, update, and delete users over a JSON API
- UUID v4 identifiers generated on the server
- Request validation (required fields and email format)
- Consistent JSON responses with proper HTTP status codes
- Auto-created database schema (no manual migrations step)
- OpenAPI 3 spec generated from PHP attributes
- Interactive Swagger UI at `/` and `/docs`
- Test suite with Pest (unit + feature tests)

## Tech stack

- PHP 8.4+
- PDO / SQLite
- [zircote/swagger-php](https://github.com/zircote/swagger-php) for the OpenAPI spec
- [Pest](https://pestphp.com/) for testing
- Apache with `mod_rewrite` (or PHP's built-in server) for URL rewriting

## Requirements

- PHP 8.4 or newer with the `pdo` and `pdo_sqlite` extensions
- [Composer](https://getcomposer.org/)

## Getting started

```bash
git clone https://github.com/viimaru/userforge.git userforge
cd userforge
composer install
```

Start the development server:

```bash
php -S localhost:8000 -t public public/index.php
```

The API is now available at `http://localhost:8000`, and Swagger UI at `http://localhost:8000/docs`.

> The built-in server needs `public/index.php` as the router script so that clean URLs like `/users/{id}` are forwarded to the application. With Apache, `public/.htaccess` handles this.

The SQLite database is created automatically at `database/database.sqlite` on the first request. It is git-ignored.

## Configuration

Configuration is done through environment variables:

| Variable      | Description                                      | Default                              |
| ------------- | ------------------------------------------------ | ------------------------------------ |
| `DB_DSN`      | Full PDO DSN                                      | `sqlite:<project>/database/database.sqlite` |
| `DB_USER`     | Database username                                 | empty                                |
| `DB_PASSWORD` | Database password                                 | empty                                |

Example with a custom SQLite file:

```bash
DB_DSN=sqlite:/tmp/userforge.sqlite php -S localhost:8000 -t public public/index.php
```

## API

Base URL: `http://localhost:8000`

| Method   | Path          | Description         |
| -------- | ------------- | ------------------- |
| `POST`   | `/users`      | Create a user       |
| `GET`    | `/users/{id}` | Get a user by ID    |
| `PUT`    | `/users/{id}` | Update a user       |
| `DELETE` | `/users/{id}` | Delete a user       |
| `GET`    | `/docs`       | Swagger UI          |
| `GET`    | `/openapi.json` | OpenAPI 3 JSON spec |

> There is currently no endpoint to list all users.

### User object

```json
{
  "user_id": "f24510e7-fca1-466f-bc2b-cdf83cdfa2bc",
  "user_name": "Jane Doe",
  "user_email": "jane@example.com",
  "user_phone": "555-0100"
}
```

### Create a user

```bash
curl -X POST http://localhost:8000/users \
  -H "Content-Type: application/json" \
  -d '{"user_name":"Jane Doe","user_email":"jane@example.com","user_phone":"555-0100"}'
```

```json
{
  "success": true,
  "message": "User Created",
  "data": { "user_id": "f24510e7-fca1-466f-bc2b-cdf83cdfa2bc" }
}
```

Status codes: `201` on success, `422` on missing/invalid fields, `405` on the wrong HTTP method.

### Get a user

```bash
curl http://localhost:8000/users/<user_id>
```

```json
{
  "success": true,
  "message": "User Found",
  "data": {
    "user_id": "f24510e7-fca1-466f-bc2b-cdf83cdfa2bc",
    "user_name": "Jane Doe",
    "user_email": "jane@example.com",
    "user_phone": "555-0100"
  }
}
```

Status codes: `200` on success, `404` when the user does not exist, `405` on the wrong HTTP method.

### Update a user

```bash
curl -X PUT http://localhost:8000/users/<user_id> \
  -H "Content-Type: application/json" \
  -d '{"user_name":"Jane Smith","user_email":"jane.smith@example.com","user_phone":"555-0200"}'
```

```json
{
  "success": true,
  "message": "User Updated",
  "data": { "user_id": "f24510e7-fca1-466f-bc2b-cdf83cdfa2bc" }
}
```

Status codes: `200` on success, `404` when the user does not exist, `422` on missing/invalid fields, `405` on the wrong HTTP method.

### Delete a user

```bash
curl -X DELETE http://localhost:8000/users/<user_id>
```

```json
{
  "success": true,
  "message": "User Deleted",
  "data": { "user_id": "f24510e7-fca1-466f-bc2b-cdf83cdfa2bc" }
}
```

Status codes: `200` on success, `404` when the user does not exist, `405` on the wrong HTTP method.

### Errors

Errors always follow the same shape:

```json
{
  "success": false,
  "message": "User Not Found"
}
```

## Documentation

The OpenAPI spec is defined with attributes in `src/Views/OpenAPI.php` and served at `/openapi.json`. Swagger UI is available at `/` and `/docs`, loading that spec.

## Testing

```bash
./vendor/bin/pest --configuration=phpunit.xml.dist
```

The suite covers routing, model persistence, controller validation/status codes, and the documentation endpoints. Tests use in-memory or temporary SQLite databases, so they don't touch your local data.

A PHP-CS-Fixer configuration is available in `.php-cs-fixer.dist.php` (the `@auto` ruleset), but the fixer itself is not installed as a dependency.

CI runs the same Pest suite on PHP 8.4 via `.github/workflows/test.yml`.

## Project structure

```
public/
  index.php          # Front controller: runs migrations, registers routes, dispatches
  .htaccess          # Apache rewrite rules
src/
  Config/
    Database.php     # PDO connection wrapper
    Migrations.php   # Creates the users table if it doesn't exist
  Controllers/
    DocsController.php # Serves Swagger UI and the OpenAPI JSON
    UserController.php # HTTP handlers, validation, JSON responses
  Models/
    UserModel.php    # User persistence and UUID generation
  Routes/
    Routes.php       # Route definitions
  Utils/Http/
    Router.php       # Method + path matching with `{param}` support
  Views/
    OpenAPI.php      # OpenAPI attributes
tests/
  Feature/           # Controller and docs tests
  Unit/              # Router and model tests
database/
  database.sqlite    # Local SQLite database (created on first run)
```

## Database schema

The `users` table is created automatically:

| Column       | Type | Notes                  |
| ------------ | ---- | ---------------------- |
| `user_id`    | TEXT | Primary key (UUID v4)  |
| `user_name`  | TEXT | Not null               |
| `user_email` | TEXT | Not null               |
| `user_phone` | TEXT | Not null               |

## Deployment

A `Procfile` is included for Heroku-style deployments:

```
web: heroku-php-apache2 public/
```

On any Apache host, point the document root to `public/` and make sure `mod_rewrite` is enabled.

## Notes and limitations

- No authentication or authorization yet.
- No pagination or listing endpoint.
- User data is stored in SQLite by default; set `DB_DSN` to use another PDO driver.
- There is no license file in the repository.

