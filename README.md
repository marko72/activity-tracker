# Activity Tracker

A simple web application that tracks user activity: login, logout,
registration, page views and button clicks. Admins can browse all events
with filters and see a daily report with a chart.

Built with plain PHP 8.1 (no framework), MySQL 8 and Docker. Composer is used
only for PSR-4 autoloading.

## Requirements

- Docker with Docker Compose v2 (on Windows and macOS: Docker Desktop)
- Git

## Setup

```bash
git clone <repo-url>
cd activity-tracker
cp .env.example .env
docker compose up -d --build
```

Then install Composer dependencies inside the `app` container
(this generates the `vendor/` autoloader, which is not committed).

Linux:

```bash
docker compose exec -u "$(id -u):$(id -g)" -e COMPOSER_HOME=/tmp/composer app composer install
```

Windows (PowerShell) and macOS:

```bash
docker compose exec app composer install
```

On Linux, `-u` makes `vendor/` owned by your user instead of root.
Docker Desktop on Windows and macOS does not need it.

The application runs at http://localhost:8080.

On the first start MySQL creates the schema and the demo admin from
`database/init.sql`. The database is also reachable from the host at
`localhost:3307` (credentials in `.env`).

If port 8080 or 3307 is already in use, change it in `docker-compose.yml`.

## Demo account

| Role  | Email               | Password   |
|-------|---------------------|------------|
| admin | `admin@example.com` | `admin123` |

Regular users can be created at `/register`.

## Pages

| Route       | Access | Description                                              |
|-------------|--------|----------------------------------------------------------|
| `/login`    | guest  | Login form                                               |
| `/register` | guest  | Registration form                                        |
| `/page-a`   | user   | "Buy a cow" button; after a click it shows "thankYou"    |
| `/page-b`   | user   | "Download" button; downloads an `.exe` file              |
| `/stats`    | admin  | Table of events with filters (date range, user, action)  |
| `/reports`  | admin  | Daily chart and table: page A/B views, Buy a cow, Download |

Logout is a POST request from the button in the navigation bar.

## Tracked events

Each event stores the user, action, target, IP address and time.

| Action         | Target                      |
|----------------|-----------------------------|
| `login`        | –                           |
| `logout`       | –                           |
| `registration` | –                           |
| `view_page`    | `page_a`, `page_b`          |
| `button_click` | `buy_cow`, `download`       |

## Assumptions

- Statistics and reports are available only to admins. The task states this
  for the statistics page; for reports it is an assumption.
- `view_page` is recorded for Page A and Page B only.
- After registration the user is logged in immediately, so both
  `registration` and `login` are recorded.
- "Buy a cow" is sent with a `fetch` POST request, so the click does not
  reload the page and does not record another `view_page`. The button is
  shown again on the next visit: repeated purchases are allowed on purpose,
  because the report counts every click and a user may buy more than one cow.
- The downloaded file is a small dummy `dummy.exe` stored in `storage/`
  (outside the web root) and sent by PHP, so the click is recorded first.
- The stats date filter is inclusive on both ends. Results are paginated,
  20 per page.
- All times are stored and shown in UTC (MySQL container default).
- Guests opening Page A or B are redirected to `/login`; logged-in users
  opening `/login` or `/register` are redirected to `/page-a`.
- Admin pages return `404 Not Found` to everyone except admins, so their
  existence is not revealed.

## Project structure

```
public/          front controller (index.php) and .htaccess
src/
  Core/          Router, View, Database, Paginator
  Controllers/   handle the request and render a template
  Services/      authentication and activity logging
  Repositories/  SQL queries (PDO prepared statements)
  Models/        User and enums (Role, Action, Target)
template/        PHP templates (layout, auth, pages, admin)
  partials/      shared template parts (pagination)
config/          configuration read from environment variables
database/        init.sql (schema and demo admin)
storage/         file served by the download button
```

Request flow: `Router` → `Controller` → `Service` → `Repository` → `PDO`.
Services hold the logic (authentication, session, what gets logged).
A controller that only reads data and has no such logic may use a
repository directly (currently `/stats` and `/reports`). SQL is always
in repositories only.

Dependencies, routes and access guards (`guest`, `auth`, `admin`) are
wired by hand in `public/index.php`.

## Reset the database

```bash
docker compose down -v
docker compose up -d
```

`-v` removes the database volume; on the next start `init.sql` runs again
and only the demo admin exists.
