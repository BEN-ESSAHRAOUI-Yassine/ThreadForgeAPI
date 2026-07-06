# Continuous Integration

## Triggers

The CI workflow (`.github/workflows/ci.yml`) runs automatically on:

- **Push** to the `main` branch
- **Pull request** targeting the `main` branch

## Workflow steps

| Step | What it does |
|---|---|
| `actions/checkout@v4` | Clones the repository |
| `shivammathur/setup-php@v2` | Installs PHP 8.3 with `mbstring`, `bcmath`, `sqlite3`, and `pdo_sqlite` (no Xdebug — `coverage: none`) |
| Cache Composer dependencies | Caches `vendor/` based on `composer.lock` hash for faster subsequent runs |
| `composer install` | Installs production + dev dependencies with `--prefer-dist` |
| Prepare environment | Copies `.env.example` to `.env`, generates `APP_KEY`, creates the SQLite database file |
| `vendor/bin/pint --test` | Checks coding style via Laravel Pint (fails the build if style violations exist) |
| `php artisan migrate` | Runs all database migrations against the SQLite database |
| `php artisan test` | Runs the full Pest test suite |

## Database: SQLite in-memory

The project already defaults to SQLite. The `phpunit.xml` configuration uses **in-memory SQLite** (`DB_DATABASE=:memory:`):

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

This means:

- No MySQL/PostgreSQL service containers are needed in CI.
- Migrations run instantly and tests are fully isolated.
- Every test gets a fresh database via the `RefreshDatabase` trait (applied globally in `tests/Pest.php`).

## AI integration: no API keys required

The project uses `laravel/ai` to generate posts, but **all AI calls are mocked or faked in tests**:

| Technique | Where |
|---|---|
| `Bus::fake()` | Tests verify that `GeneratePostJob` is dispatched but never executed |
| `$this->mock(AiGenerationService::class)` | The AI generation service is replaced with a mock that returns predetermined data |
| `Http::fake()` | External HTTP calls (e.g. Groq API) are intercepted and return fake responses |

As a result, **no `AI_DEFAULT`, `GROQ_API_KEY`, `OPENAI_API_KEY`, or any AI provider key is required** in CI.

The queue is set to `sync` in `phpunit.xml`, so jobs run synchronously during tests when not faked.

## Reproducing locally

```bash
composer install
cp .env.example .env
php artisan key:generate --force
touch database/database.sqlite
php artisan migrate
php artisan test
```

To check coding style:

```bash
vendor/bin/pint --test
```

To auto-fix style issues:

```bash
vendor/bin/pint
```
