# WEB2 Final Project

Course deliverables for the Modern Movie Discovery & Social Platform project.

## Stack

- PHP with Laravel using MVC
- MySQL database

## Database task

This repository contains the database layer for the assigned objectives: user authentication, the movie catalogue with TMDB data, and the API integrations named in the project brief. See [database/README.md](database/README.md) for migration setup and integration boundaries. The Word report is in [docs/Database_Design_Task_2.docx](docs/Database_Design_Task_2.docx).

## Frontend guidelines

- [Frontend Design Guidelines](docs/Frontend_Design_Guidelines.docx) defines the human-readable layout, design, MVC, and integration guidance.
- [AGENTS.md](AGENTS.md) gives coding agents repository-specific instructions.
- [CONTRIBUTING.md](CONTRIBUTING.md) defines the branch, commit, and pull request workflow.

## Team workflow

Use the branch and pull request process in CONTRIBUTING.md. The main-branch protection settings are documented in .github/MAIN_BRANCH_RULES.md.

## Task 7 integrations

- [Task 7 API Integrations](docs/Task_7_API_Integrations.docx) documents weather, maps/geolocation, sentiment, calendar, and real-time discussion. Sentiment uses Cloudflare Workers AI's hosted English DistilBERT SST-2 classifier. Set `CLOUDFLARE_ACCOUNT_ID` and `CLOUDFLARE_API_TOKEN` in `.env`; the Free plan currently includes 10,000 neurons per day and rejects over-limit requests without billing.
- Weather uses Open-Meteo and nearby cinemas use OpenStreetMap data through Overpass as no-key defaults; the page includes provider attribution. Open-Meteo's free API is for non-commercial use.

## Running the integrated tasks

Requires PHP 8.2 or newer, Composer, and MySQL. Blade templates use the shared inline styles; no Node build is required.

1. Run `composer install` and copy `.env.example` to `.env`.
2. Create an empty MySQL database and configure `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.
3. Run `php artisan key:generate` and `php artisan migrate`.
4. For local demonstration data, run `php artisan db:seed --class=TeamDemoSeeder`.
5. Run `php artisan serve`. With XAMPP in `C:\xampp\htdocs\Web2`, use `http://localhost/Web2/public` instead.

Run `php artisan migrate` after pulling. The forward migration restores the sentiment columns on databases that already applied the cleanup migration; previously saved sentiment results were deleted and must be regenerated.

The seeder creates local demonstration accounts and runs only in local/testing environments. Do not use its accounts outside local development. Users can register, manage their profile, change passwords, and request password-reset links.

## Authentication

Registration creates ordinary active users with a password hashed by Laravel. Sign-in and registration are rate-limited, inactive accounts cannot sign in, and profile forms cannot change a user's role or account status. Users can edit their name, email, and bio, change a password, or request a reset link. Reset links use Laravel's password broker; with the local `MAIL_MAILER=log` setup, the link is written to `storage/logs/laravel.log`.

GitHub sign-in appears when `GITHUB_OAUTH_CLIENT_ID` and `GITHUB_OAUTH_CLIENT_SECRET` are set in `.env`. Create a GitHub OAuth App and use `<APP_URL>/auth/github/callback` as its callback URL; set `GITHUB_OAUTH_REDIRECT_URI` to the exact same URL. For the local `php artisan serve` URL, that is `http://127.0.0.1:8000/auth/github/callback`. GitHub sign-in requires a verified email and does not persist the access token. A GitHub-authenticated user can also set an initial local password from profile settings.
Member flow: sign in, open **For you**, edit genre/actor/director preferences, then manage **My lists** or browse **Community**. Private lists are visible only to their owner. Public lists remain editable only by their owner.

Admin flow: sign in, open **Admin**, then manage users, edit local movies, use the existing review moderation screen, and inspect statistics and activity. Suspended users cannot sign in or retain a session. Administrators cannot suspend, demote, or delete themselves.

Task 6 uses normalized catalogue relationships, viewing history, and the team's 1–10 review scale. Task 8 adds private/public lists with unique movie membership. Task 11 reuses existing review moderation and adds administration and activity tracking. All features share the team's charcoal and muted-gold Blade layout.

Set `TMDB_READ_ACCESS_TOKEN` for live discovery. Without it, discovery and details use saved catalogue data. Review text is sent to Cloudflare only after the owner or an administrator requests analysis. Keep `CLOUDFLARE_API_TOKEN` in `.env`; never commit it. The local demo contains six saved films with unavailable-poster placeholders.

## Integration tests

The authentication feature suite is `tests/Feature/AuthenticationFlowTest.php`. It covers account creation, privileged-field protection, login/logout and suspension, profile/password changes, password-reset tokens, and GitHub callback validation. Run `php artisan test --filter=AuthenticationFlowTest` with the isolated test database configured below. The existing suite passed 26 tests and 172 assertions on the authentication branch; live GitHub OAuth credentials and delivered email were not exercised.

Create a separate empty MySQL database with `_test_` in its name. Copy `.env` to `.env.testing`, set `APP_ENV=testing` and point its database credentials to this isolated database. Never use the demonstration or shared team database for tests. Run `php artisan test`; the suite migrates the isolated database and checks recommendations, list ownership, admin permissions, suspension, normalized movie edits, moderation, and unique viewer statistics.

The merge sequence was PR #7 runtime foundation → PR #6 API integrations → PR #8 recommendations → PR #9 movie lists → PR #10 administration. Each dependent branch was synchronized after its prerequisite merged.

## Final team integration

Implementation notes are in [Task 6](docs/Task_6_Integration.docx), [Task 8](docs/Task_8_Integration.docx), and [Task 11](docs/Task_11_Integration.docx). All three were visually checked in Microsoft Word at 100% zoom. The combined notes and tests are on the final task-11 branch.

The team leader merged PRs #7 → #6 → #8 → #9 → #10 in dependency order. After each prerequisite merges, update and retarget the next PR to `main` and inspect its diff before merging. If squash merging changes the prerequisite history, remove already-merged changes from the next PR through the agreed team workflow; do not force-push shared branches without agreement.

Authentication is implemented with Laravel's session guard. Registration creates regular active users; login enforces account status; and profile/password updates keep role and account status out of user-controlled fields. Review/watch-history owners should retain the shared internal movie IDs and the 1–10 rating scale. Movie detail URLs continue to use TMDB IDs.

The TMDB owner must supply `TMDB_READ_ACCESS_TOKEN` privately in their local environment, clear cached configuration, and verify live discovery, details and posters. Do not commit credentials. This integration was verified using the saved catalogue because no live token was available.

On a fresh checkout, follow the setup above and run `php artisan migrate` against a dedicated project database. Use the demo seeder only for local demonstrations. Create an isolated `_test_` MySQL database in `.env.testing`, then run `php artisan test`. Finally, exercise member login, preferences, recommendations, private/public lists, admin access, review moderation and suspension together with the other teammates' completed features. Each teammate remains responsible for their assigned objectives before the final course demonstration.
