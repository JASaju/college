# Emama College website (emama.edu.bd) — Laravel 13 + Laravel AI SDK

Standalone version of the old PGCB *school module*, rebuilt for a **college (HSC, class XI–XII)**.
Bangla-first public site + admin panel + AI assistant.

## What is included
| Area | Details |
|---|---|
| Public site | Home (slider + notice board), info pages / menus, notices, photo gallery, committee / teachers / staff, results (year + class + exam), daily attendance PDF, anonymous student counts |
| Admin `/admin` | Notices, info pages (rich text or PDF), members, students, academic years, results, attendance, gallery |
| **AI (laravel/ai)** | 1) **CollegeAssistant** – public chat widget; answers only from your own data through tools (`SearchPages`, `SearchNotices`, `FindMember`, `ResultInfo`). 2) **NoticeWriter** – in *Admin → Notice → New*, turns rough notes into a formal Bangla + English notice (structured output). |
| Database | Laravel migrations and curated starter seed data |

## Install (PHP 8.3+, Composer, MySQL/MariaDB)
Use Node.js 22.18.x, 24.11+, or 26+ for the frontend toolchain.

```bash
composer install         composer update  # also installs laravel/ai
php artisan key:generate
```
Copy `.env.example` to `.env` (PowerShell: `Copy-Item .env.example .env`), then set the database values.
Create an empty database `emama_college`, set `DB_*` in `.env`, then run:
```bash
php artisan migrate --seed
```

```bash
php artisan storage:link    # makes uploaded files public
php artisan serve
```
php artisan tinker  # make your password delete previous
DB::table('users')->insert([ 'name' => 'Admin', 'email' => 'esaju.cse@gmail.com', 'email_verified_at' => now(), 'password' => Hash::make('12345678'), 'role' => 'admin', 'created_at' => now(), 'updated_at' => now(), ]);

### Image and PDF uploads

Admin uploads are stored under `storage/app/public/uploads/`; their relative paths are saved in the corresponding database columns. Run `php artisan storage:link` from the application root after extracting the ZIP and whenever `public/storage` is missing. On Laragon, also check the active `php.ini` has
`file_uploads=On`, `upload_max_filesize=12M`, and `post_max_size=16M`, then
restart Apache. PHP may silently omit a selected file when its configured
limit is lower than the app's per-field limit.

No default administrator or password is seeded. Set `COLLEGE_ADMIN_NAME`,
`COLLEGE_ADMIN_EMAIL`, and a unique `COLLEGE_ADMIN_PASSWORD` (at least 16
characters) in a protected environment file/secret manager before the initial
`php artisan db:seed`. Remove the bootstrap password from the environment after
the administrator is created. Never reuse a sample/default password.

Review [Security and deployment](docs/security-deployment.md) before publishing.

## Turn on the AI
Put **one** provider key in `.env` and pick the provider:
```
COLLEGE_AI_PROVIDER=gemini      # gemini | openai | anthropic
GEMINI_API_KEY=...              # or OPENAI_API_KEY / ANTHROPIC_API_KEY
COLLEGE_AI_MODEL=               # optional; empty = SDK default model
```
Optional: `php artisan vendor:publish --provider="Laravel\Ai\AiServiceProvider"` to get `config/ai.php`
(not required for this app). Set `COLLEGE_AI_ENABLED=false` to hide the chatbot and the notice helper.

Code map: `app/Ai/Agents/*`, `app/Ai/Tools/*`, `app/Ai/AiConfig.php`,
`app/Http/Controllers/ChatController.php`, `resources/views/partials/chat.blade.php`.

## Customise
* College name / contact → `.env` (`COLLEGE_*`) and `config/college.php` (menus, classes, groups, terms).
* Logo → put `public/logo.png`.
* Seeded pages contain placeholder text; edit them in **Admin → তথ্য পাতা**.
* Seeded “চেয়ারম্যানের নাম” / “অধ্যক্ষের নাম” members are placeholders — edit them.

## Notes
* Chat history is stored per visitor session, capped at 20 messages, and scheduled for deletion after 30 days by default. Visitors can clear a thread; deploy Laravel's scheduler to enforce retention when nobody is chatting.
* Rich text is sanitized with an element/attribute allowlist. Only trusted staff should get accounts.
* `robots.txt` and `sitemap.xml` are generated dynamically. Configure `APP_URL` to the canonical public HTTPS URL before deployment.
* The supplied SQL attachment is not imported or included. Use reviewed Laravel migrations against a backed-up target database.
* Run tests: `php artisan test` (needs the SQLite driver or change `phpunit.xml`).
