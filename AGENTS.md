# AGENTS.md

Instructions for AI coding agents working in this repository. Written by hand.

## What this is

`job-tracker`: a Laravel 13 web app that tracks my job hunt. Each user has their own job applications
(companies are shared); each application has a status (wishlist, applied, interviewing, offer, rejected).
Blade pages styled by simple.css from a CDN, plus a versioned JSON API under `/api/v1`, documented in
`docs/API.md`. No starter kit, no front-end build step, no JavaScript.

## Stack

- PHP 8.5, Laravel 13, SQLite (`database/database.sqlite`, not committed). Served locally by Laravel
  Herd at `http://job-tracker.test`.
- Auth: hand-written session login for the pages. The API uses Laravel Sanctum Bearer tokens only
  (`auth:sanctum`); it has no session and accepts no cookie.
- Tests: Pest with `RefreshDatabase`, against an in-memory SQLite database (see `phpunit.xml`).
- Style: Pint (Laravel preset). Static analysis: Larastan, level 5 (`phpstan.neon`).

## Commands

- Install: `composer install`, then `cp .env.example .env` and `php artisan key:generate`
- Database: `php artisan migrate`, then `php artisan db:seed` for sample data
- Test: `php artisan test`
- Lint: `composer lint` (Pint `--test`, then PHPStan with `--memory-limit=1G`)
- Fix style: `composer fix`

CI (`.github/workflows/ci.yml`) runs Pint, PHPStan and the tests. A change is done when all three pass.

## Layout

- `app/Enums/ApplicationStatus.php`: the five statuses, stored as strings, with `label()`.
- `app/Models/`: `User` (hasMany `jobApplications`, `HasApiTokens`), `Company` (hasMany
  `jobApplications`), `JobApplication` (belongsTo `company` and `user`).
- `app/Http/Requests/`: `JobApplicationRequest` (the only rules for creating and updating an application,
  web and API) and `Api/V1/ListJobApplicationsRequest` (the API list's filters).
- `app/Policies/JobApplicationPolicy.php`: the ownership rule. Anyone but the owner gets a 404.
- `app/Services/JobApplicationService.php`: every write to an application (create, update, delete) and
  the applied_on rule.
- `app/Http/Controllers/`: thin. `JobApplicationController`, `CompanyController`, `Auth/*`, and
  `Api/V1/JobApplicationController`, `Api/V1/TokenController`.
- `routes/web.php`: the pages. `routes/api.php`: the API, `prefix('v1')`, `auth:sanctum` and `throttle:api`.
- `bootstrap/app.php`: middleware, and the one render callback that gives every API error one shape.
- `app/Providers/AppServiceProvider.php`: the `login` and `api` rate limiters; `preventLazyLoading`.
- `resources/views/`, `database/`, `tests/Feature/` (one file per feature), `docs/API.md`.

## Conventions

- Follow the code that `php artisan make:*` generates (no `declare(strict_types=1)` in this repo).
- Controllers: get validated input from a form request, call `Gate::authorize()` for any one application,
  call the service, return a response. New validation goes in a form request, never inline.
- A policy does not filter queries: lists are always scoped with `$request->user()->jobApplications()`.
- Business rules live in the service, shared by web and API. The service never touches the request,
  the session, redirects or JSON.
- Models use `$fillable` and `casts()`. `user_id` is never fillable.
- Every list eager-loads what it uses. Lazy loading throws outside production.
- Logs: user ids, never emails, passwords or tokens.
- `docs/API.md` changes in the same PR as the API. Every feature has a test. Test names describe behaviour.
- English everywhere: code, comments, commit messages, PR descriptions.

## Never do this

- Never edit a migration that has already run or been pushed. Write a new migration instead.
- Never run `php artisan migrate:fresh`, `migrate:reset`, `migrate:rollback`, `db:wipe`,
  `git reset --hard` or `rm -rf`. They destroy data or work. Ask me, and I will run them myself.
- Never read, print or edit `.env`. It holds the app key.
- Never edit `vendor/`, `composer.lock` by hand, or `.github/workflows/ci.yml` (the cohort template).
- Never weaken a validation rule or an authorization check.

## How to help me

I am in Phase 2 of the residency: we pair, and I own the spec and the tests.

- I write the acceptance criteria and the failing tests first, and commit them. You implement against them.
- You may edit files after I approve each edit. Keep changes small and tell me which files you will touch.
- Never edit or delete a test I wrote to make it pass. If you think a test is wrong, stop and tell me why.
- Never weaken validation or authorization to make something pass. Stop and tell me instead.
- Ask before every command. Never run the commands listed under "Never do this".
- In plan mode, list the files you would touch and why, and stop there.