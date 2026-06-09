# Symfony MongoDB User Records API

Production-style REST API built with PHP 8.4, Symfony 7.4 LTS, Doctrine MongoDB ODM, Symfony Messenger, Redis, and Docker.

## Architecture

The API uses layered application boundaries:

- `Controller` validates HTTP input, resolves client IPs, dispatches messages, and formats responses.
- `Controller` maps validated request/query DTOs and delegates use cases to services.
- `Request`, `Query`, and `Response` contain DTOs for request validation, list query validation, and JSON output.
- `Service` contains application use cases such as producing create messages and listing records.
- `Message` and `MessageHandler` implement asynchronous persistence.
- `Client` hides the external IP geolocation API behind `IpLocationClientInterface`.
- `Factory` creates MongoDB documents from messages and geolocation results.
- `Repository` contains all MongoDB query, pagination, sorting, and persistence logic.

The POST controller does not persist data. It delegates to `CreateUserRecordProducer`, which dispatches `CreateUserRecordMessage`; `CreateUserRecordMessageHandler` performs IP lookup, document creation, and persistence.

## Technology Stack

- PHP 8.4
- Symfony 7.4 LTS
- Doctrine MongoDB ODM
- Symfony Messenger
- Redis async transport
- MongoDB
- Symfony HttpClient
- Nelmio ApiDocBundle / Scalar UI
- PHPUnit
- PHPStan
- PHP CS Fixer
- Docker Compose

## Setup

Only Docker and Docker Compose are required locally.

```bash
make build
make up
make composer-install
```

The API is available at:

```text
http://localhost:8080
```

API documentation is available at:

```text
http://localhost:8080/api/doc
```

## Environment

Default environment variables are in `.env`:

```dotenv
APP_ENV=dev
MONGODB_URL=mongodb://mongodb:27017
MONGODB_DB=app
MESSENGER_TRANSPORT_DSN=redis://redis:6379/messages
MESSENGER_FAILED_TRANSPORT_DSN=redis://redis:6379/failed_messages
IP_LOCATE_BASE_URL=https://www.iplocate.io/api/lookup
IP_LOCATE_TIMEOUT=2.0
```

## Makefile Commands

```bash
make build
make up
make down
make restart
make composer-install
make test
make phpstan
make cs-fix
make ecs
make consume
make bash
```

`make up` starts the API and the async worker. `make consume` can still be used to run a foreground worker manually:

```bash
php bin/console messenger:consume async -vv
```

## API Examples

Create a record:

```bash
curl -i -X POST http://localhost:8080/api/user-records \
  -H 'Content-Type: application/json' \
  -d '{
    "firstName": "John",
    "lastName": "Doe",
    "phoneNumbers": ["+380971234567", "+380631234567"]
  }'
```

Successful response:

```http
HTTP/1.1 202 Accepted
```

List records:

```bash
curl 'http://localhost:8080/api/user-records?page=1&limit=20&sort=createdAt&direction=desc'
```

Example response:

```json
{
  "items": [
    {
      "id": "018f8b7c-8f1f-7000-9000-000000000001",
      "firstName": "John",
      "lastName": "Doe",
      "phoneNumbers": ["+380971234567"],
      "ipAddress": "8.8.8.8",
      "countryCode": "US",
      "countryName": "United States",
      "createdAt": "2026-01-01T12:00:00+00:00",
      "updatedAt": "2026-01-01T12:00:00+00:00"
    }
  ],
  "pagination": {
    "page": 1,
    "limit": 20,
    "total": 1
  }
}
```

Validation error format:

```json
{
  "code": 400,
  "message": "Validation failed",
  "errors": [
    {
      "field": "firstName",
      "message": "This value should not be blank."
    }
  ]
}
```

## Sorting and Pagination

Supported query parameters:

- `page`, default `1`
- `limit`, default `20`, maximum `100`
- `sort`, one of `createdAt`, `firstName`, `lastName`
- `direction`, one of `asc`, `desc`

Default sorting is `createdAt desc`. Invalid sort fields or directions return `400 Bad Request`.

## Worker

The async worker is started by Docker Compose:

```bash
make up
```

The worker consumes `CreateUserRecordMessage`, looks up geolocation using `IpLocateClient`, and saves the MongoDB document. If the external API fails, the record is still saved with `countryCode` and `countryName` set to `null`.

To inspect worker logs:

```bash
docker compose logs -f worker
```

## Tests and Quality

Run tests:

```bash
make test
```

Run static analysis:

```bash
make phpstan
```

Run code style fixer:

```bash
make cs-fix
```

Run ECS:

```bash
make ecs
```

Tests mock the external geolocation API and do not perform real HTTP requests.
