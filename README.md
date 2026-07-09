# ThreadForge API

## Overview

**ThreadForge API** is a headless Laravel REST API that helps technology content creators transform raw technical content into optimized X (Twitter) posts using AI.

The platform allows users to:

- Create reusable style configurations (Blueprints)
- Submit raw content such as notes, blog articles, markdown files, or GitHub README content
- Generate structured social media posts through AI
- Manage generated content lifecycle
- Interact with an AI Ghostwriter Assistant
- Use conversation memory and tool calling capabilities

This project is **API-only** and contains no frontend.

---

## Business Goal

Provide an affordable internal alternative to content repurposing tools such as Taplio and Buffer while maintaining full control over style, prompts, AI workflows, and generated content.

---

# 🚀 Features

# 🔐 Authentication

Users can:

- Register securely
- Login securely
- Logout securely

Authentication is powered by **Laravel Sanctum** with Bearer Token authentication.

---

# 🎨 Blueprint Management

Users can:

- Create blueprints
- Edit blueprints
- View blueprint details
- List all blueprints
- Delete blueprints
- Duplicate blueprints

Each blueprint includes:

- Title
- Description
- Rules (JSON array)
- Target audience
- Tone
- Max hashtags
- Max characters
- Allow emojis
- Forbidden words (JSON array)
- Additional rules

---

# 📝 Raw Content Submission

Users can:

- Submit raw technical content (notes, blogs, markdown, READMEs)
- List all submissions
- View submission details

Each raw content includes:

- Title
- Raw content body
- Blueprint association
- Status

## RawContent Status values

| Value | Description |
|---|---|
| `pending` | Awaiting AI processing |
| `processing` | AI generation in progress |
| `completed` | AI generation finished successfully |
| `failed` | AI generation failed |

Submission is **asynchronous** — the API returns `202 Accepted` immediately and processes AI generation via a queue job.

---

# 🤖 AI Post Generation

The system:

- Processes raw content using the associated blueprint rules
- Generates structured output via `laravel/ai`
- Validates response against a strict schema
- Persists the generated post
- Handles failures with automatic retries

Generated output structure:

```json
{
  "hook_propose": "string",
  "body_points": ["string"],
  "technical_readability_score": 0,
  "suggested_hashtags": ["string"],
  "tone_compliance_justification": "string"
}
```

## Queue Retry Strategy

| Attempt | Delay |
|---|---|
| 1st retry | 10 seconds |
| 2nd retry | 30 seconds |
| 3rd retry | 60 seconds |

---

# 📋 Post Lifecycle

Users can:

- View generated posts
- View post details
- Update publication status

## GeneratedPost Status values

| Value | Description |
|---|---|
| `draft` | Generated but not published |
| `posted` | Published to X (Twitter) |
| `archived` | Archived |

Status transitions:

- Moving to `posted` automatically sets the `posted_at` timestamp
- Moving from `posted` to another status clears `posted_at`

---

# 💬 AI Ghostwriter Assistant

Users can:

- Chat with an AI assistant about a specific generated post
- Request alternative hooks
- Get tone adjustments
- Generate more hashtags
- Request multiple variations

The assistant uses:

- **Tool Calling** — Real Laravel tools to access blueprint rules (`GetCampaignRules`) and post history (`GetPostHistory`)
- **Conversation Memory** — Remembers previous messages within the same conversation via `laravel/ai` memory capabilities
- **Contextual Awareness** — Understands the post content and blueprint constraints

---

# 🛠 Installation

### Prerequisites

- PHP 8.3+
- Composer
- Node.js + NPM
- MySQL

### Installation Steps

1. Clone the repository

```bash
git clone https://github.com/BEN-ESSAHRAOUI-Yassine/ThreadForgeAPI.git
cd threadforgeapi
```

2. Install dependencies

```bash
composer install
npm install
```

3. Environment configuration

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure database

Edit `.env`:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=threadforge
DB_USERNAME=root
DB_PASSWORD=
```

5. Configure AI provider

Set your preferred AI provider key in `.env`:

```ini
OPENAI_API_KEY=your-key-here
# or
GROQ_API_KEY=your-key-here
```

6. Run migrations

```bash
php artisan migrate
```

7. Generate API documentation

```bash
php artisan scribe:generate
```

8. Start the queue worker (required for AI generation)

```bash
php artisan queue:work
```

9. Start the development server

```bash
php artisan serve
```

The API will be available at:

```
http://127.0.0.1:8000/api
```

### Development Script

```bash
npm run dev
```

Starts the PHP server, queue listener, and Vite concurrently.

---

# 📁 Directory Structure

```text
app/
├── Ai/
│   ├── Agents/
│   │   └── PostChatAgent.php
│   └── Tools/
│       ├── GetCampaignRules.php
│       └── GetPostHistory.php
├── Enums/
│   ├── GeneratedPostStatus.php
│   └── RawContentStatus.php
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── BlueprintController.php
│   │   ├── ChatController.php
│   │   ├── GeneratedPostController.php
│   │   └── RawContentController.php
│   ├── Requests/
│   │   ├── Auth/
│   │   │   ├── LoginRequest.php
│   │   │   └── RegisterRequest.php
│   │   ├── BlueprintRequest.php
│   │   ├── ChatRequest.php
│   │   ├── RawContentRequest.php
│   │   └── UpdateGeneratedPostStatusRequest.php
│   └── Resources/
│       ├── BlueprintResource.php
│       ├── GeneratedPostResource.php
│       ├── RawContentResource.php
│       └── UserResource.php
├── Jobs/
│   └── GeneratePostJob.php
├── Models/
│   ├── Blueprint.php
│   ├── GeneratedPost.php
│   ├── RawContent.php
│   └── User.php
├── Providers/
│   ├── AppServiceProvider.php
│   └── TelescopeServiceProvider.php
└── Services/
    ├── AiGenerationService.php
    ├── AuthService.php
    └── BlueprintService.php

config/
├── ai.php
├── sanctum.php
├── scribe.php
└── telescope.php

database/
├── factories/
│   ├── BlueprintFactory.php
│   ├── GeneratedPostFactory.php
│   ├── RawContentFactory.php
│   └── UserFactory.php
├── migrations/
└── seeders/
    └── DatabaseSeeder.php

routes/
└── api.php

tests/
├── Feature/
│   ├── Ai/
│   │   ├── GetCampaignRulesToolTest.php
│   │   └── GetPostHistoryToolTest.php
│   ├── Auth/
│   │   ├── LoginTest.php
│   │   ├── LogoutTest.php
│   │   ├── RegistrationTest.php
│   │   └── SanctumProtectionTest.php
│   ├── Blueprint/
│   │   ├── CreateBlueprintTest.php
│   │   ├── DeleteBlueprintTest.php
│   │   ├── DuplicateBlueprintTest.php
│   │   ├── ListBlueprintTest.php
│   │   └── UpdateBlueprintTest.php
│   ├── Chat/
│   │   ├── ChatAccessTest.php
│   │   ├── ChatMemoryTest.php
│   │   ├── ChatMessageMaxLengthTest.php
│   │   └── ChatMessageTest.php
│   ├── GeneratedPost/
│   │   ├── GeneratedPostAccessTest.php
│   │   ├── GeneratedPostResourceTest.php
│   │   ├── ListGeneratedPostTest.php
│   │   └── UpdateGeneratedPostStatusTest.php
│   ├── Queue/
│   │   └── GeneratePostTest.php
│   ├── RawContent/
│   │   ├── ContentStatusTest.php
│   │   ├── ListRawContentTest.php
│   │   └── SubmitRawContentTest.php
│   └── ExampleTest.php
├── Unit/
│   ├── Enums/
│   │   ├── GeneratedPostStatusTest.php
│   │   └── RawContentStatusTest.php
│   ├── Models/
│   │   ├── BlueprintModelTest.php
│   │   ├── GeneratedPostModelTest.php
│   │   ├── RawContentModelTest.php
│   │   └── UserModelTest.php
│   ├── Services/
│   │   ├── AiGenerationServiceTest.php
│   │   ├── AuthServiceTest.php
│   │   └── BlueprintServiceTest.php
│   └── ExampleTest.php
├── Pest.php
└── TestCase.php
```

---

# 🛣 API Endpoints

## Authentication

| Method | URI | Controller | Action |
|---|---|---|---|
| POST | `/api/register` | `AuthController` | `register` |
| POST | `/api/login` | `AuthController` | `login` |
| POST | `/api/logout` | `AuthController` | `logout` |

## Blueprints

| Method | URI | Controller | Action |
|---|---|---|---|
| GET | `/api/blueprints` | `BlueprintController` | `index` |
| POST | `/api/blueprints` | `BlueprintController` | `store` |
| GET | `/api/blueprints/{blueprint}` | `BlueprintController` | `show` |
| PUT | `/api/blueprints/{blueprint}` | `BlueprintController` | `update` |
| DELETE | `/api/blueprints/{blueprint}` | `BlueprintController` | `destroy` |
| POST | `/api/blueprints/{blueprint}/duplicate` | `BlueprintController` | `duplicate` |

## Raw Contents

| Method | URI | Controller | Action |
|---|---|---|---|
| GET | `/api/raw-contents` | `RawContentController` | `index` |
| POST | `/api/raw-contents` | `RawContentController` | `store` |
| GET | `/api/raw-contents/{rawContent}` | `RawContentController` | `show` |

## Generated Posts

| Method | URI | Controller | Action |
|---|---|---|---|
| GET | `/api/generated-posts` | `GeneratedPostController` | `index` |
| GET | `/api/generated-posts/{generatedPost}` | `GeneratedPostController` | `show` |
| PATCH | `/api/generated-posts/{generatedPost}/status` | `GeneratedPostController` | `update` |

## AI Assistant

| Method | URI | Controller | Action |
|---|---|---|---|
| POST | `/api/posts/{post}/chat` | `ChatController` | `__invoke` |

## User

| Method | URI | Controller | Action |
|---|---|---|---|
| GET | `/api/user` | Closure | Returns current user |

---

# 🗄 Database Design

## Tables

- `users`
- `blueprints`
- `raw_contents`
- `generated_posts`
- `agent_conversations`
- `agent_conversation_messages`
- `personal_access_tokens`

## Relationships

- **User → Blueprints:** One user has many blueprints (`hasMany`)
- **User → RawContents:** One user has many raw contents (`hasMany`)
- **User → GeneratedPosts:** One user has many generated posts through raw contents (`hasManyThrough`)
- **Blueprint → RawContents:** One blueprint has many raw contents (`hasMany`)
- **RawContent → GeneratedPost:** One raw content has one generated post (`hasOne`)
- **GeneratedPost → RawContent:** One generated post belongs to one raw content (`belongsTo`)

## Eloquent Casts

| Model | Field | Cast |
|---|---|---|
| `Blueprint` | `rules` | `array` |
| `Blueprint` | `forbidden_words` | `array` |
| `Blueprint` | `allow_emojis` | `boolean` |
| `Blueprint` | `max_hashtags` | `integer` |
| `Blueprint` | `max_caracteres` | `integer` |
| `RawContent` | `statut` | `RawContentStatus` (enum) |
| `GeneratedPost` | `body_points` | `array` |
| `GeneratedPost` | `suggested_hashtags` | `array` |
| `GeneratedPost` | `payload_brut` | `array` |
| `GeneratedPost` | `statut` | `GeneratedPostStatus` (enum) |
| `GeneratedPost` | `technical_readability_score` | `integer` |
| `GeneratedPost` | `posted_at` | `datetime` |

## MCD

![MCD Screenshot](public/images/mcd.png)

## MLD

![MLD Screenshot](public/images/mld.png)

---

# 📌 Laravel Concepts Used

### API Resources

Used for consistent JSON responses:

- `BlueprintResource`
- `GeneratedPostResource`
- `RawContentResource`
- `UserResource`

### Form Requests

Used for validation:

- `RegisterRequest` — Registration validation
- `LoginRequest` — Login validation
- `BlueprintRequest` — Blueprint CRUD validation
- `RawContentRequest` — Raw content submission validation (including blueprint ownership check)
- `UpdateGeneratedPostStatusRequest` — Status update validation
- `ChatRequest` — Chat message validation (max 5000 characters)

### Service Classes

Business logic extracted from controllers:

- `AuthService` — Login attempt and token creation
- `BlueprintService` — Blueprint duplication
- `AiGenerationService` — AI prompt building and generation

### Queue Jobs

- `GeneratePostJob` — Async AI generation with retry support (3 tries)

### Enums

- `RawContentStatus` — `pending`, `processing`, `completed`, `failed`
- `GeneratedPostStatus` — `draft`, `posted`, `archived`

### Eloquent Casts

Array, boolean, integer, datetime, and backed enum casts.

### Sanctum

API token authentication with Bearer tokens.

### laravel/ai

- **Structured Output** — Schema-validated AI responses
- **Tool Calling** — Real Laravel tools (`GetCampaignRules`, `GetPostHistory`)
- **Conversation Memory** — Per-user, per-post conversation persistence

### Named Routes

All routes are named for clean references.

### Route Model Binding

Models are automatically resolved in route parameters.

---

# 🛠 Technologies Used

- **Laravel 13**
- **PHP 8.3+**
- **MySQL**
- **Eloquent ORM**
- **Laravel Sanctum**
- **Laravel AI**
- **Laravel Queues**
- **Laravel Telescope**
- **Scribe**
- **Pest PHP**

---

# 🔒 Security Measures

The application implements several Laravel security best practices:

- Sanctum token authentication
- Password hashing
- CSRF protection
- Form Request validation
- Ownership verification (user_id match)
- Protected routes via `auth:sanctum` middleware
- Sensitive fields excluded from API responses (password, remember_token)

---

# 🧪 Testing (Pest)

The project uses **Pest PHP** — an elegant testing framework built on top of PHPUnit.

**Total test files: 34** (24 Feature, 10 Unit)

### Configuration

Pest is configured in `tests/Pest.php`:

```php
pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Unit');
```

- All tests automatically refresh the database
- The `phpunit.xml` file uses an SQLite in-memory database for testing
- The queue is faked using `Bus::fake()` to prevent real job execution
- AI generation calls are mocked via `$this->mock(AiGenerationService::class)` or intercepted via `Http::fake()`
- **No external AI provider is contacted while running tests**

### Test Coverage

- **Auth:** Registration, login, logout, Sanctum protection
- **Blueprints:** Create, list, view, update, delete, duplicate, authorization
- **Raw Contents:** Submit, list, view, status lifecycle, authorization
- **Generated Posts:** List, view, status transitions, resource structure, authorization
- **Chat:** Send messages, access control, memory, max length validation
- **Queue:** Job dispatching, AI generation flow, retry strategy
- **AI Tools:** `GetCampaignRules` and `GetPostHistory` tool tests
- **Enums:** Value correctness and count assertions
- **Models:** Fillable attributes, casts, relationships, factories, traits
- **Services:** AuthService, BlueprintService, AiGenerationService

**Response codes tested:** Login (200 / 401), Protected routes (401 / 200), Validation (422), Asynchronous content generation (202 + `Bus::fake()`).

### Running Tests

Run all tests:

```bash
php artisan test
```

Run a specific file:

```bash
php artisan test tests/Feature/Blueprint/CreateBlueprintTest.php
```

Run with coverage (requires Xdebug or PCOV):

```bash
php artisan test --coverage
```

---

# 🐞 Debugging

### Laravel Telescope

Access at `/telescope`

Used to:

- Inspect requests
- View exceptions
- Monitor queries
- Debug authorization

### API Flow Diagram

![API Request Flow](public/images/requestflow.png)

### Sanctum Authentication Flow

![Sanctum Authentication Flow](public/images/sanctum.png)

---

# 📋 API Documentation

Full interactive API documentation is generated with **Scribe**.

Generate documentation:

```bash
php artisan scribe:generate
```

Access at:

```
http://127.0.0.1:8000/docs
```

---

# 📁 Storage

No file uploads are used in this project. All data is stored in the database.

---

# ⚙️ Continuous Integration

A GitHub Actions workflow is configured at `.github/workflows/ci.yml`.

It runs automatically on:
- **Push** to the `main` branch
- **Pull request** targeting the `main` branch

The workflow:
- Installs PHP 8.3 with SQLite extensions
- Caches Composer dependencies for faster runs
- Installs project dependencies via `composer install`
- Prepares the Laravel environment (`.env`, `APP_KEY`, SQLite database)
- Checks coding style with Laravel Pint
- Runs database migrations
- Executes all Pest tests

A green check ✅ means all tests pass. A red cross ❌ indicates failing tests.

---

# 🚀 Deployment

Deployment to **Azure** is planned as the next phase of the project.

This section will be updated after production deployment. Production deployment will include:
- Production environment configuration
- Queue worker for asynchronous AI generation
- `APP_DEBUG=false`
- Public API URL

---

# 🚀 Deployment on Microsoft Azure

## 1. Azure Virtual Machine

The application is deployed on a Microsoft Azure Virtual Machine with the following specifications:

| Specification | Value |
|---|---|
| Operating System | Ubuntu 24.04 LTS |
| Size | B2ls |
| vCPUs | 2 |
| RAM | 4 GB |
| Storage | 30 GB Standard SSD |

This VM size is well-suited for a Laravel REST API because the application is **API-only** — it serves JSON responses, runs queue jobs for AI generation, and does not render views or serve static assets. The 2 vCPUs handle concurrent PHP-FPM requests and the queue worker, while 4 GB RAM is sufficient for Composer operations, PHP-FPM pools, MySQL, and Nginx. The 30 GB SSD provides enough storage for the application code, vendor dependencies, and database data.

---

## 2. SSH Connection

The VM is accessed via SSH using a private key:

```bash
ssh -i threadforge-key.pem ybenessahraoui@<PUBLIC_IP>
```

- **SSH (Secure Shell)** is a cryptographic network protocol used for secure remote administration. It encrypts all traffic between the client and the server, preventing eavesdropping and tampering.
- **PEM private key** (`threadforge-key.pem`) is the private half of an SSH key pair created during the Azure VM provisioning. Azure stores the public key on the server at `~/.ssh/authorized_keys`.
- **Public key authentication** replaces password-based login. The client proves possession of the private key, and the server verifies it against the stored public key. This is more secure than passwords because keys are long, randomly generated, and cannot be guessed.
- **First connection fingerprint:** The first time you connect, SSH displays the server's host key fingerprint and asks for confirmation. This protects against man-in-the-middle attacks by verifying you are connecting to the correct server. The fingerprint is stored in `~/.ssh/known_hosts` after acceptance.

---

## 3. Updating Ubuntu

Commands executed:

```bash
sudo apt update
sudo apt upgrade -y
```

- `sudo apt update` refreshes the local package index from the Ubuntu repositories, retrieving the latest list of available packages and their versions.
- `sudo apt upgrade -y` upgrades all installed packages to their latest versions. The `-y` flag automatically confirms the upgrade without interactive prompts.

This ensures the system has the latest security patches and bug fixes before installing new software.

---

## 4. Installed Software

The following software was installed:

- **PHP 8.3** — The runtime for Laravel. Laravel requires PHP 8.1+, and version 8.3 provides the latest performance improvements and language features.
- **PHP Extensions:** `php8.3-cli`, `php8.3-common`, `php8.3-mysql`, `php8.3-curl`, `php8.3-mbstring`, `php8.3-xml`, `php8.3-zip`, `php8.3-bcmath`, `php8.3-intl`, `php8.3-gd`
  - `mysql` — Database connectivity via MySQLi and PDO
  - `curl` — HTTP requests for AI provider APIs (Groq)
  - `mbstring` — Multibyte string handling
  - `xml` / `xmlreader` / `xmlwriter` / `SimpleXML` — XML parsing for API responses and Scribe documentation
  - `zip` — Composer package archive extraction
  - `bcmath` — Arbitrary precision arithmetic
  - `intl` — Internationalization support
  - `gd` — Image processing
  - `Zend OPcache` — PHP bytecode caching for performance
- **Composer** — PHP dependency manager used to install Laravel and its packages into the `vendor/` directory.
- **Git** — Version control system used to clone the repository onto the server.
- **Nginx** — Web server and reverse proxy that serves the Laravel application. Nginx is preferred for its event-driven architecture and efficient static file handling.
- **MySQL Server** — Relational database used to store all application data (users, blueprints, raw contents, generated posts, agent conversations).

---

## 5. Clone Repository

```bash
cd /var/www
sudo git clone https://github.com/BEN-ESSAHRAOUI-Yassine/ThreadForgeAPI.git threadforgeapi

sudo chown -R ybenessahraoui:ybenessahraoui /var/www/threadforgeapi
```

The repository is cloned from GitHub into `/var/www/threadforgeapi`. The `/var/www` directory is the standard location for web application files on Linux. Nginx will serve the application from the `public/` subdirectory.

---

## 6. Composer

```bash
cd /var/www/threadforgeapi
composer install
```

- `composer install` reads the `composer.json` file and downloads all required PHP packages into the `vendor/` directory.
- The **vendor/** directory contains all third-party libraries (the Laravel framework and its dependencies).
- **Autoload** is generated by Composer (via `vendor/autoload.php`) so classes can be loaded automatically without explicit `require` statements.
- **Package discovery** registers service providers and facades from installed packages into the Laravel application.

> **Note:** Some commands (like `php artisan scribe:generate`) required dev dependencies. In a standard production deployment, `composer install --no-dev` is used to exclude development-only packages. However, during this initial deployment, dev dependencies were included to generate API documentation.

---

## 7. Environment Configuration

The `.env` file was configured with production values:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=http://<PUBLIC_IP>

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=threadforgeapi
DB_USERNAME=threadforgeapi
DB_PASSWORD=********

QUEUE_CONNECTION=database
```

- `APP_ENV=production` — Tells Laravel it is running in production mode, which affects error handling, logging, and configuration caching behavior.
- `APP_DEBUG=false` — Disables detailed error pages. In production, showing stack traces to users is a security risk.
- `APP_URL` — The base URL of the application, used for URL generation.
- `DB_*` — Database connection settings pointing to the local MySQL server with a dedicated database and user.
- `QUEUE_CONNECTION=database` — Configures the queue driver to use the database (`jobs` table) instead of synchronous processing. This is required for the asynchronous AI generation workflow: raw content submission returns `202 Accepted`, then `GeneratePostJob` processes it in the background.

---

## 8. MySQL Configuration

```sql
CREATE DATABASE threadforgeapi
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Creates a database named `threadforgeapi`. `utf8mb4` supports the full Unicode character set including emojis, and `utf8mb4_unicode_ci` is the recommended collation for accurate sorting and comparison.

```sql
CREATE USER 'threadforgeapi'@'localhost'
IDENTIFIED BY '********';
```

Creates a dedicated MySQL user that can only connect from `localhost` (the same server). This restricts access to local connections only.

```sql
GRANT ALL PRIVILEGES ON threadforgeapi.*
TO 'threadforgeapi'@'localhost';
```

Grants the user full permissions on all tables within the `threadforgeapi` database. The user cannot access other databases, limiting the blast radius in case of credential compromise.

```sql
FLUSH PRIVILEGES;
```

Reloads the grant tables to apply the changes immediately.

**Why a dedicated MySQL user is preferred over root:** Using `root` for an application is a security risk. If the application credentials are leaked, an attacker would have full database control (all databases, all servers). A dedicated user is scoped to a single database and can be easily revoked or rotated without affecting other services.

---

## 9. Database Migration

```bash
php artisan migrate --force
```
If you have seeders:
```bash
php artisan db:seed --force
```
Runs all pending database migrations to create the application tables (users, blueprints, raw_contents, generated_posts, personal_access_tokens, jobs, sessions, etc.). The `--force` flag is required in production because Laravel prompts for confirmation when `APP_ENV=production` to prevent accidental data loss.

---

## 10. Laravel Optimization

```bash
php artisan optimize
```

The `optimize` command consolidates Laravel's configuration, routes, and services into cached files for faster boot times. It runs three underlying commands:

- `config:cache` — Merges all configuration files into a single cached file (`bootstrap/cache/config.php`), reducing file reads on every request.
- `route:cache` — Compiles route registrations into a cached file for faster route matching.
- `event:cache` — Caches event and listener registrations.

---

## 11. Set permissions
```bash
sudo chown -R www-data:www-data /var/www/threadforgeapi

sudo find storage -type d -exec chmod 775 {} \;
sudo find bootstrap/cache -type d -exec chmod 775 {} \;
```
## 12. Nginx Configuration

The following server block was created at `/etc/nginx/sites-available/threadforgeapi`:

```nginx
server {
    listen 80;
    listen [::]:80;

    server_name _;

    root /var/www/threadforgeapi/public;
    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico {
        access_log off;
        log_not_found off;
    }

    location = /robots.txt {
        access_log off;
        log_not_found off;
    }

    error_page 404 /index.php;

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Configuration directives explained:

| Directive | Explanation |
|---|---|
| `listen 80; listen [::]:80;` | Listens on port 80 for both IPv4 and IPv6 connections. |
| `server_name _;` | Catch-all server name — responds to any hostname. |
| `root /var/www/threadforgeapi/public;` | Sets the document root to Laravel's `public/` directory. Only this directory is exposed to the web; application code remains inaccessible. |
| `index index.php;` | Tries `index.php` as the default file when a directory is requested. |
| `charset utf-8;` | Sets the `Content-Type` header charset to UTF-8. |
| `try_files $uri $uri/ /index.php?$query_string;` | First tries the exact URI as a file, then as a directory, then passes the request to `index.php` (Laravel's front controller) with the query string preserved. This enables Laravel's routing. |
| `location = /favicon.ico` / `location = /robots.txt` | Disables logging for these common requests to reduce log noise. |
| `error_page 404 /index.php;` | Sends 404 errors to Laravel for custom error handling. |
| `location ~ \.php$` | Matches PHP file requests and passes them to PHP-FPM via a Unix socket. The `snippets/fastcgi-php.conf` include sets standard FastCGI parameters. |
| `location ~ /\.(?!well-known).*` | Denies access to all hidden files (starting with `.`) except `.well-known` (used for SSL certificates). |

Commands executed:

```bash
sudo ln -s /etc/nginx/sites-available/threadforgeapi /etc/nginx/sites-enabled/
```

Creates a symbolic link from `sites-available` to `sites-enabled`, enabling the virtual host. This convention allows disabling a site by removing the symlink without deleting the configuration file.

```bash
sudo rm /etc/nginx/sites-enabled/default
```

Removes the default Nginx virtual host to prevent conflicts with the application.

```bash
sudo nginx -t
```

Tests the Nginx configuration for syntax errors before reloading.

```bash
sudo systemctl restart nginx
```

Restarts Nginx to apply the new configuration.

---

## 13. Queue Worker Service

A systemd service was created at `/etc/systemd/system/threadforge-worker.service`:

```ini
[Unit]
Description=ThreadForge Laravel Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
Restart=always
RestartSec=5

WorkingDirectory=/var/www/threadforgeapi

ExecStart=/usr/bin/php artisan queue:work --sleep=3 --tries=3 --timeout=120

[Install]
WantedBy=multi-user.target
```

Service directives explained:

| Directive | Explanation |
|---|---|
| `Description` | Human-readable name for the service. |
| `After=network.target` | Ensures the network is available before starting the service. |
| `User=www-data` | Runs the worker as the web server user, matching file ownership. |
| `Group=www-data` | Sets the group to the web server group. |
| `Restart=always` | Automatically restarts the worker if it crashes or exits. |
| `RestartSec=5` | Waits 5 seconds before restarting. |
| `WorkingDirectory=/var/www/threadforgeapi` | Sets the working directory so that relative paths in `ExecStart` resolve correctly. |
| `ExecStart=/usr/bin/php artisan queue:work --sleep=3 --tries=3 --timeout=120` | Starts the Laravel queue worker. `--sleep=3` sleeps for 3 seconds when idle (no jobs). `--tries=3` retries failed jobs up to 3 times. `--timeout=120` kills a job if it runs longer than 120 seconds. |
| `WantedBy=multi-user.target` | Configures the service to start automatically when the system enters multi-user mode (normal boot). |

Commands executed:

```bash
sudo systemctl daemon-reload
```

Reloads systemd's unit files so it recognizes the new service.

```bash
sudo systemctl enable threadforge-worker
```

Enables the service to start automatically on boot.

```bash
sudo systemctl start threadforge-worker
```

Starts the service immediately.

```bash
sudo systemctl status threadforge-worker
```

Displays the service status, confirming it is active and running.

**Why a systemd service is preferred over manually running `php artisan queue:work`:**

A systemd service ensures the queue worker:
- Starts automatically on server boot
- Restarts automatically if it crashes or exits
- Runs in the background without a terminal session
- Logs output to the systemd journal (`journalctl -u threadforge-worker`)
- Can be managed with standard systemd commands (`start`, `stop`, `restart`, `status`)

Manually running the worker would require an active SSH session and would stop when the session ends.

---

## 14. Deployment Verification

The following checks confirmed the deployment was successful:

- **PHP installed:** `php -v` returns PHP 8.3.6
- **Composer installed:** `composer --version` returns Composer 2.7.1
- **MySQL running:** `systemctl is-active mysql` returns `active`
- **Nginx running:** `systemctl is-active nginx` returns `active`
- **Database migrated:** `php artisan migrate:status` shows all migrations as `Yes`
- **Queue worker active:** `systemctl is-active threadforge-worker` returns `active`
- **API reachable:** `curl http://localhost/api/login` returns HTTP `405 Method Not Allowed` — expected because `POST` is required. This confirms Nginx, PHP-FPM, and Laravel routing are working correctly.
- **Postman testing:** The API was tested through its public IP address with various endpoints (register, login, blueprints, raw contents, generated posts, chat) and all returned the expected responses.

---

# 📁 Documentation Assets

The `docs/` directory contains:
- `testlocal.png` — Local test execution screenshot
- `testgithubactions.png` — GitHub Actions CI pipeline screenshot
- `CI.md` — CI workflow documentation

![Local Test Screenshot](docs/testlocal.png)

![GitHub Actions Screenshot](docs/testgithubactions.png)

![deployement Screenshot](docs/testapiazure.png)
