# CodeUp CMS-HRM

CodeUp combines a French-language public website, a content management workspace, and a staff portal. It runs on Laravel 13 with PHP 8.4 and uses server-rendered Blade views.

## Try the public demo

Open /demo from the public site to try the team workspace. The staff, HR, and publishing views use fictional records and save edits in your browser. The demo runs without sign-in or a database connection. Use the menu next to the profile to reset the sample records.

## What is included

- Public homepage, services, portfolio, offers, journal, published pages, and contact form.
- CMS page and article editing, cover images, draft previews, publishing, site identity settings, and a contact inbox.
- Employee directory, active and inactive records, departments, employment dates, PDF exports, and access to linked accounts.
- Administrator, editor, and employee roles. Employee accounts can download their documents and submit, track, or cancel pending leave requests. Administrators can approve or reject requests.
- Private storage for personnel files and a separate media library for site images.

## Run locally

Requires PHP 8.4 with PDO SQLite, mbstring, OpenSSL, fileinfo, and GD, plus Composer.

~~~sh
composer install
cp .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
~~~

Use the equivalent copy command on Windows. Generate a private setup code using php -r "echo bin2hex(random_bytes(24)), PHP_EOL;". Put it in APP_SETUP_TOKEN in .env and restart the server if it is running. Open /setup, enter the code, and create the administrator account. That endpoint closes after the first administrator is created.

For a containerized start, copy .env.example, set APP_KEY and APP_SETUP_TOKEN, and run docker compose up --build. The Compose app is available at http://localhost:8080 and keeps SQLite, uploads, and personnel files in the codeup-data volume.

## Use the workspace

1. Create the first administrator through /setup and then sign in.
2. Open Publication, then Pages or Articles. Save a draft, open its preview, and switch its visibility to publish.
3. Open Administration and Identité du site to edit the homepage headline and introduction.
4. Add a record under Employés. Under Administration and Utilisateurs, create an employee account linked to that record.
5. Upload a private document under Dossiers du personnel. Review requests under Congés after the employee submits them in Mon espace.
6. Review incoming contact messages under Publication and Messages du site.

To give an editor access, create an account with the Éditeur role. Editors can manage published pages, articles, categories, and site images. Personnel and financial data require an administrator account.

## Deploy and maintain

The Dockerfile serves Laravel through FrankenPHP. Set APP_URL to the public HTTPS URL, APP_KEY to a unique Laravel key, APP_DEBUG=false, and SESSION_SECURE_COOKIE=true. The startup script runs idempotent migrations and seeds. Set APP_SETUP_TOKEN only for the first setup. For a single replica, mount a persistent volume at /data. Back up the database, private documents, and public media together. MySQL or PostgreSQL can also be configured through the standard Laravel database environment variables.

Set APP_PASSWORD_RECOVERY=false until an SMTP provider is configured. After configuring the mail variables from config/mail.php, enable recovery with APP_PASSWORD_RECOVERY=true. Administrators can change passwords for accounts from the Users screen.

When upgrading an existing install, back up its database and files before running migrations. Existing pages and articles keep their public visibility. Previously uploaded personnel documents remain readable from the authenticated download route when their original files are retained in storage/app/public/employee_files. The supplied Caddy configuration blocks direct access to that path. Other web servers should apply the same rule before deployment.

## Verification

~~~sh
php vendor/bin/phpunit
composer audit --locked --no-dev
~~~
