# Booking System

Small Laravel app: hotel + room inventory with a public search endpoint. Has both a Blade web UI and a JSON API.

## Stack

- Laravel 13 / PHP 8.4
- PostgreSQL (runs on the host, not in Docker)
- Redis for cache (in Docker)
- Sanctum for API tokens
- Blade + Tailwind 4 (Vite)
- Pest for tests
- Nginx + PHP-FPM via Docker Compose

## Features

| Area | What you get |
|---|---|
| Web auth | `/login`, `/logout`. Session-based. Login throttled to 6/min. |
| API auth | `/api/login`, `/api/logout`. Sanctum bearer tokens. Login throttled to 5/min. |
| Hotels | List with `city` + `rating` filters and pagination. Full CRUD on web + API. |
| Rooms | List filtered by hotel. Full CRUD on web + API. |
| Soft deletes | Both tables have `deleted_at`. Deleting a hotel also soft-deletes its rooms. |
| Search | Public `/search` page and `/api/search` endpoint. Cached in Redis (5 min). Cache flushed on any hotel/room write. Throttled to 30/min. |
| API docs | Scribe page at `/docs`. OpenAPI YAML at `/docs.openapi`. Auto-built Postman collection at `/docs.postman`. |
| UI | Tailwind 4. Pointer cursor + small brightness lift on buttons, underline on links, dim + `not-allowed` on disabled controls. |
| Tests | Pest. 34 tests / 97 assertions. SQLite in-memory, no real DB needed. |

## Project layout

```
app/
├── Http/
│   ├── Controllers/{Api,Web}/...
│   ├── Requests/{Auth,Hotel,Room,Search}/...
│   └── Resources/{HotelResource,RoomResource,Search/...}
├── Models/{Hotel,Room,User}.php
├── Services/{AuthService,HotelService,RoomService,SearchService}.php
├── Repositories/
│   ├── Contracts/{HotelRepositoryInterface,RoomRepositoryInterface}.php
│   └── Eloquent/{HotelRepository,RoomRepository}.php
└── Providers/{AppServiceProvider,RepositoryServiceProvider}.php
```

Flow: controller → service → repository. Controllers stay thin. The search cache key is `sha1(city|checkin|checkout|guests)`, tagged with `search` so a single `Cache::tags(['search'])->flush()` clears it.

## What you need

- Docker + Docker Compose (tested with Docker 29)
- PostgreSQL 14+ on your machine, listening on `localhost:5432`
- Ports `8080` and `6379` free

You do **not** need PHP or Composer on the host. Everything runs inside the `app` container.

## Setup

One command:

```bash
cp .env.example .env
make setup
```

That does: create the DB if it's missing → build the image → start the stack → `composer install` → `php artisan key:generate` → `npm install` → `npm run build` → `migrate --seed` → generate API docs.

When it finishes, open <http://localhost:8080>.

Demo login:

```
demo@example.com / password
```

`make help` lists every target.

### Setup without `make`

```bash
# 1. Create the database
createdb -h localhost -U postgres booking-system
# (or: psql -h localhost -U postgres -c 'CREATE DATABASE "booking-system";')

# 2. Env file
cp .env.example .env

# 3. Boot the stack
docker compose up -d --build

# 4. Install deps, build assets, migrate
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app npm install
docker compose exec app npm run build
docker compose exec app php artisan migrate --seed
```

### Running without Docker

If you have PHP 8.4 + Composer locally, change `DB_HOST` in `.env` to `localhost` and:

```bash
composer install
php artisan key:generate
npm install && npm run build
php artisan migrate --seed
php artisan serve
```

You also need a local Redis if `CACHE_STORE=redis`. Otherwise switch it to `file` in `.env`.

## Daily commands

Via the Makefile:

```bash
make test       # run pest
make logs       # tail container logs
make fresh      # drop + re-seed the DB
make shell      # bash inside the app container
make docs       # regenerate Scribe docs
```

Without it:

```bash
docker compose exec app ./vendor/bin/pest
docker compose logs -f
docker compose exec app php artisan migrate:fresh --seed
docker compose exec app bash
```

## Trying the API

Two options.

### 1. Browser docs (Scribe)

Boot the stack, open <http://localhost:8080/docs>.

Every endpoint is listed with its request shape, an example response, and a **Try it out** button. Paste your bearer token in the auth banner once and all protected calls reuse it.

Also:

- `/docs.openapi` — OpenAPI 3 YAML
- `/docs.postman` — Postman collection generated from the controller annotations (refreshed by `make docs`)

### 2. Postman collection (in the repo)

```
docs/postman/
├── booking-system.postman_collection.json
└── booking-system.postman_environment.json
```

Open Postman → File → Import → drop both files in. Select the **Booking System (local)** environment.

Folders inside the collection:

| Folder | Requests | Notes |
|---|---|---|
| **Auth** | Login, Logout | Login posts the demo creds. Its test script grabs the returned token and saves it to `{{token}}`. Every other request already uses that variable. |
| **Hotels** | List, Create, Update, Delete | Create saves the new id to `{{hotel_id}}`. Update + Delete pick that id up automatically. List shows the filter and pagination query string. |
| **Rooms** | Create, Update, Delete | Create reuses `{{hotel_id}}` and saves `{{room_id}}`. Update + Delete read it from there. |
| **Search** | Search availability | Public GET. Edit the query params to test a different city, dates or guest count. Seeded cities: Paris, London, New York, Tokyo, Dubai. |

Collection variables:

| Variable | Default | Filled by |
|---|---|---|
| `{{base_url}}` | `http://localhost:8080` | You, if you point this at a deployed instance |
| `{{token}}` | empty | The `Auth → Login` test script |
| `{{hotel_id}}` | `1` | The `Hotels → Create hotel` test script |
| `{{room_id}}` | `1` | The `Rooms → Create room` test script |

A clean run, top to bottom:

1. `Auth → Login` — sets `{{token}}`.
2. `Hotels → List hotels` — sanity-check filters + pagination.
3. `Hotels → Create hotel` — sets `{{hotel_id}}`, returns 201.
4. `Hotels → Update hotel` — partial PUT, returns 200.
5. `Rooms → Create room` — uses `{{hotel_id}}`, sets `{{room_id}}`, returns 201.
6. `Rooms → Update room` — partial PUT, returns 200.
7. `Search → Search availability` — the new room should show up with `total_price = price_per_night * nights`.
8. `Rooms → Delete room` and `Hotels → Delete hotel` — both return 204. Deleting the hotel also soft-deletes its rooms.
9. `Auth → Logout` — revokes the token. Protected calls now return 401.

## Rate limits

| Endpoint | Limit |
|---|---|
| `POST /login` (web) | 6/min/IP |
| `POST /api/login` | 5/min/IP |
| `GET /api/hotels` | 60/min/IP |
| `GET /api/search` | 30/min/IP |

Over the limit returns 429.

## Database

Two app tables on top of Laravel's defaults:

- `hotels` — id, name, city (indexed), country, rating 1-5 (indexed), timestamps, `deleted_at`.
- `rooms` — id, hotel_id (FK, cascade on hard delete), name, price_per_night (decimal), max_occupancy, available_rooms, timestamps, `deleted_at`. Plus a composite index on `(hotel_id, max_occupancy, available_rooms)` to keep search fast.

Both use soft deletes. Soft-deleting a hotel cascades to its rooms.

Set `DB_LOGGING=true` in `.env` to log every SQL query to `storage/logs/laravel.log` at debug level — handy when you want to see what the search query actually does.

## Notes

- The seeder creates one demo user, ten hotels across five cities (Paris, London, New York, Tokyo, Dubai), and 3-7 rooms per hotel. One room per hotel is sold out and one fits a single guest, so the filters are easy to test.
- Search results sit in Redis for 5 minutes under the `search` tag. Any hotel/room create, update or delete flushes the tag.
- Tests run on SQLite in-memory and the array cache driver (set in `phpunit.xml`), so they don't touch your local Postgres or Redis. 34 tests / 97 assertions covering auth (web + API), hotel CRUD, room CRUD, search service and search API.
