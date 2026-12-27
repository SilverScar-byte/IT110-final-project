# IT 110 Final Project · Developer Portfolio

**Jericho Ariate Adalla** · BS Information Technology · Caraga State University

This application presents a developer portfolio and gives its owner a private dashboard for maintaining projects and reading inquiries. Visitors can explore the portfolio and send a message without an account. A project saved in the dashboard appears on the public page when it is next loaded.

**Demonstration video** — https://drive.google.com/file/d/10rjpdj9VnvD5_WjlMq1i04TYTjpaV2TF/view?usp=sharing

## Objectives

- Present the owner's background, technical skills, projects and leadership experience on desktop and mobile.
- Let the owner publish and maintain project records without editing the site source.
- Protect administrative actions and private messages through authentication, authorization and server-side validation.

## Features

| Scope | Implementation |
| --- | --- |
| Mandatory · Public portfolio | Profile, About, technical skills, selected projects, leadership experience, contact information and social links |
| Mandatory · Administration | Owner sign-in, dashboard totals and recent projects, project listing, creation, editing and deletion |
| Mandatory · Persistence | SQLite storage, validated project fields, optional HTTP/HTTPS project links and newest-first publication |
| Bonus · Contact form | Validated name, email and message, inline errors, submission feedback and a limit of five attempts per minute per IP |
| Bonus · Private inbox | Paginated messages, unread indicators, full-message view and an explicit Mark as Read action |

The interface supports responsive layouts and light, dark and system themes. Contact submissions stay in the database. No external email service is required.

## Screenshots

These captures use a separate SQLite database with demonstration projects, accounts and inquiries. The public contact identifiers are masked in the form screenshot.

### Public portfolio

![Portfolio introduction and public navigation](docs/screenshots/portfolio.png)

### Manage Projects

![Owner project list with project categories and edit and delete controls](docs/screenshots/projects.png)

### Contact form

![Contact section with sample name, email and message](docs/screenshots/contact.png)

### Private inbox

![Owner inbox with read and unread demonstration messages](docs/screenshots/inbox.png)

## Technology stack

| Layer | Tools |
| --- | --- |
| Server and storage | PHP, Laravel 12, Eloquent ORM, SQLite |
| User interface | Vue 3, TypeScript, Inertia.js 2, FormKit, Tailwind CSS, Radix Vue and Lucide |
| Routes and assets | Ziggy and Vite |
| Testing | Laravel feature tests and PHPUnit 11 |

## Fresh installation

Start in the extracted project root, where `artisan`, `composer.lock` and `package-lock.json` are located. Use a new directory and a local terminal. The commands below work in PowerShell and common Unix shells.

### Prerequisites

- PHP 8.2 or a compatible newer PHP 8.x release with PDO SQLite, mbstring, XML, OpenSSL, cURL and the extensions required by Composer.
- Composer 2, Node.js and npm. The validation environment used PHP 8.2.12, Composer 2.9.2, Node.js 24.20.0 and npm 11.19.0.
- Write access to `database/`, `storage/` and `bootstrap/cache/`.

### 1. Configure Laravel and SQLite

```sh
php -r "if (!file_exists('.env')) copy('.env.example', '.env');"
composer install
php artisan key:generate
```

Generate the key once for the new installation. Keep it private. In `.env`, set the local URL and keep the SQLite driver selected.

```dotenv
APP_ENV=local
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
```

Leave `DB_DATABASE` unset to use `database/database.sqlite`. Check that the shell does not override these settings. The migrations also create the tables used by database sessions and caching.

```sh
php -r "if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');"
php artisan migrate
```

A fresh database starts without an owner, projects or messages. No seeding or private database copy is needed.

### 2. Create the owner

Confirm the database path first. Run the following command in an interactive terminal that supports hidden password input.

```sh
php artisan owner:create
```

Enter a name, an unused email address and a unique password twice. The password must contain at least 12 characters and fit within 72 UTF-8 bytes. The command stores a password hash and lowercases the email address. Save the credentials privately.

Only one owner can be created. The command cannot promote an existing user or reset a password. Public registration is disabled. Guests are redirected to sign in, and signed-in non-owners receive HTTP 403 on dashboard routes. Deleting the owner account removes dashboard access until a new owner is created.

### 3. Build and run

```sh
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Open [the portfolio](http://127.0.0.1:8000/) or [sign in](http://127.0.0.1:8000/login) with the lowercase owner email. For live frontend development, keep the PHP server running and run `npm run dev` in a second terminal.

### 4. Demonstrate the application

1. Open **Manage Projects** and add a project with a title, category and description. The project URL is optional.
2. Refresh the public portfolio and check **Selected Projects**. Edit the demonstration project and refresh again to confirm persistence.
3. Submit a sample inquiry through **Contact**. In **Inbox**, open it and select **Mark as Read**. Reload to confirm the status persists.
4. Delete only the demonstration project and check that it disappears from the public listing.

## Testing and validation

Run these commands from the project root after installation. Stop the Vite development server before checking the production assets.

```sh
npm run build
npx vue-tsc --noEmit
php artisan test
```

The PHPUnit configuration uses in-memory SQLite. Before running tests, ensure no external database environment variables or cached Laravel configuration override the testing settings.

| P6.4 consolidated validation | Recorded result |
| --- | --- |
| Automated suite | 47 tests passed, 373 assertions |
| TypeScript | Passed with no errors |
| Vite production build | Passed |
| Browser verification | Passed in Edge with production assets and isolated SQLite |

The browser run covered the public portfolio and profile, owner sign-in, guest and non-owner restrictions, project changes across reloads, contact validation and throttling, inbox pagination and read status, mobile and desktop widths, and light and dark themes.

During P7.1, a separate installation using the lockfiles, `.env.example` and a new SQLite database reproduced the production build, TypeScript check and all 47 passing tests (373 assertions). The screenshots above came from that installation.

## Dependency security review

P6.4 recorded **12 moderate npm findings** and no low, high or critical findings. The locked Composer audit reported no advisories or abandoned packages. The npm count includes dependent packages affected by three underlying advisories.

- [glob cancellation handling](https://github.com/advisories/GHSA-3g3m-2fjr-6pw4) can allow filesystem traversal to continue after a timeout.
- [minimatch pattern expansion](https://github.com/advisories/GHSA-g3hv-75wg-m249) can cause excessive resource use.
- [minimatch escaping](https://github.com/advisories/GHSA-c859-jr93-m5j4) can produce unexpected file matches.

The affected paths include Tailwind CSS, Vue type checking and linting tools. P6.4 identified no direct exposure through the tested HTTP endpoints. The warnings remain open pending a separately approved dependency review. Audit counts can change as advisories are published.

The clean installation also reported deprecation warnings for `eslint` 9.39.5, `glob` 10.5.0 and `lodash.isequal` 4.5.0. These notices are separate from the vulnerability count.

```sh
composer audit --locked
npm audit --registry=https://registry.npmjs.org
```

## Submission files

Include the source, migrations, both lockfiles, `.env.example`, this README and `docs/screenshots/`. Keep local environment files, credentials, SQLite databases, logs, generated assets and installed dependencies out of the submission. If preparing a ZIP manually, use a clean source copy because ordinary ZIP tools can include ignored files.
