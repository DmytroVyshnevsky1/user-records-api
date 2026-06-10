# User Records API

REST API for collecting user records with phone numbers and client IP geolocation.

The API accepts create requests asynchronously: `POST /api/user-records` returns `202 Accepted`, then a Symfony Messenger worker reads the message from Redis, enriches it with IP location data, and persists the document to MongoDB.

## Stack

- PHP 8.4
- Symfony 7.4 LTS
- Doctrine MongoDB ODM
- Symfony Messenger
- Redis
- MongoDB
- Nelmio ApiDocBundle with Scalar UI
- PHPUnit, PHPStan, ECS, PHP CS Fixer
- Docker Compose

## Quick Start

Requirements:

- Docker
- Docker Compose
- `make`

Initialize the project:

```bash
make init
```

This command builds Docker images, installs Composer dependencies, starts the API, MongoDB, Redis, and the async worker.

After startup:

```text
Application: http://localhost:8080
API docs:    http://localhost:8080/api/doc
```

Open the API documentation to inspect endpoints, request bodies, query parameters, and response schemas.

## Daily Usage

Show available commands:

```bash
make
```

Start the application:

```bash
make start
```

Stop the application:

```bash
make down
```

Restart the application:

```bash
make restart
```

Watch worker logs:

```bash
docker compose logs -f worker
```

## Make Commands

```text
make init              Build images, install dependencies, and start the app.
make start             Start API, MongoDB, Redis, and async worker.
make down              Stop and remove Docker Compose containers.
make restart           Restart the application stack.
make build             Build Docker images.
make composer-install  Install Composer dependencies inside Docker.
make test              Run PHPUnit tests.
make phpstan           Run PHPStan static analysis.
make ecs               Run Easy Coding Standard checks.
make cs-fix            Run PHP CS Fixer.
make consume           Run Messenger worker in the foreground.
make bash              Open a shell in the app container.
```

## Architecture

- `Controller` maps validated request/query DTOs and delegates work to services.
- `Request` contains request DTOs with Symfony attribute validation.
- `Query` contains query DTOs with Symfony attribute validation.
- `Service` contains application use cases such as producing create messages and listing records.
- `Message` and `MessageHandler` implement asynchronous persistence.
- `Client` hides the external IP geolocation API behind `IpLocationClientInterface`.
- `Factory` creates MongoDB documents from messages and geolocation results.
- `Repository` contains MongoDB persistence, sorting, and pagination logic.
- `Response` contains response DTOs for API output.

Create flow:

```text
HTTP POST
  -> CreateUserRecordController
  -> CreateUserRecordProducer
  -> Redis async transport
  -> CreateUserRecordMessageHandler
  -> IpLocateClient
  -> UserRecordRepository
  -> MongoDB
```

List flow:

```text
HTTP GET
  -> ListUserRecordsController
  -> UserRecordListProvider
  -> UserRecordRepository
  -> MongoDB
```

## Async Worker

The worker is defined as a Docker Compose service and starts with `make init` or `make start`.

It consumes `CreateUserRecordMessage` from Redis transport `async`. If the external IP location API fails, the record is still saved with nullable location fields.

The failed-message transport uses a separate Redis stream:

```dotenv
MESSENGER_TRANSPORT_DSN=redis://redis:6379/messages
MESSENGER_FAILED_TRANSPORT_DSN=redis://redis:6379/failed_messages
```

## Configuration

Default local values are stored in `.env`:

```dotenv
APP_ENV=dev
MONGODB_URL=mongodb://mongodb:27017
MONGODB_DB=app
MESSENGER_TRANSPORT_DSN=redis://redis:6379/messages
MESSENGER_FAILED_TRANSPORT_DSN=redis://redis:6379/failed_messages
IP_LOCATE_BASE_URL=https://www.iplocate.io/api/lookup
IP_LOCATE_TIMEOUT=2.0
DEFAULT_URI=http://localhost:8080
```

## Quality Checks

Run tests:

```bash
make test
```

Run static analysis:

```bash
make phpstan
```

Run coding standard checks:

```bash
make ecs
```

Run PHP CS Fixer:

```bash
make cs-fix
```

Tests mock the external geolocation API and do not perform real HTTP requests.
