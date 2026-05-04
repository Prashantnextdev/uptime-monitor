# Uptime Monitor

A Laravel 13 application implementing a website uptime monitoring system with client management, website health checks, email alerts, and a Vue.js frontend.

## What we built

- **Client management** via email address
- **Website registration** per client
- **Automated uptime checks** for configured websites
- **10-second HTTP timeout** for each check
- **Database storage** for clients, websites, and checks
- **Email alerts** when a website transitions from up to down
- **Vue.js SPA** for creating clients/websites and viewing status
- **Table view** showing each client, their websites, and current running status

## Key features

### Backend

- `Client`, `Website`, and `Check` Eloquent models
- Migrations for `clients`, `websites`, and `checks`
- `app:check-websites` artisan command to poll websites
- Scheduler configured to run the command every 15 minutes
- Email notification using Laravel Mail when a site goes down
- APIs for client listing, website listing, client creation, website creation, and status dashboard

### Frontend

- Vue 3 single-file component in `resources/js/App.vue`
- Axios calls for API requests
- Forms to create new clients and websites
- Table view with website status, response time, and last-checked time
- Confirmation dialog before visiting a website link

## Files changed / added

- `database/migrations/*` — created `clients`, `websites`, and `checks` tables
- `app/Models/Client.php`
- `app/Models/Website.php`
- `app/Models/Check.php`
- `database/seeders/DatabaseSeeder.php`
- `app/Console/Commands/CheckWebsites.php`
- `app/Mail/WebsiteDown.php`
- `resources/views/emails/website-down.blade.php`
- `resources/views/emails/website-down-plain.blade.php`
- `app/Http/Controllers/ApiController.php`
- `routes/web.php`
- `resources/js/App.vue`
- `resources/js/app.js`
- `vite.config.js`
- `bootstrap/app.php`
- `README.md`

## Setup instructions

### 1. Install dependencies

```bash
composer install
npm install
```

### 2. Configure environment

Copy the `.env.example` file and update the database/mail settings:

```bash
cp .env.example .env
php artisan key:generate
```

Set your database connection values in `.env`.

### 3. Run migrations and seed data

```bash
php artisan migrate
php artisan db:seed
```

### 4. Build frontend assets

For production build:

```bash
npm run build
```

For development:

```bash
npm run dev
```

### 5. Start Laravel server

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Then open the app in your browser:

- `http://127.0.0.1:8000/`
- or if using Vite dev server: `http://127.0.0.1:5173/`

## How to use the app

1. Open the app in your browser.
2. Create a new client using an email address.
3. Create a new website and assign it to a client.
4. The dashboard will show all clients and website statuses.
5. The system monitors websites every 15 minutes and updates status.

## API endpoints

- `GET /api/clients` — list all clients
- `POST /api/clients` — create client
- `GET /api/websites?client_id={id}` — list websites for a client
- `POST /api/websites` — create website
- `GET /api/clients-with-websites` — list clients with website statuses

## Cron job setup

To run the scheduler every minute, add this to your server's crontab:

```cron
* * * * * cd /path/to/uptime-monitor && php artisan schedule:run >> /dev/null 2>&1
```

Replace `/path/to/uptime-monitor` with the full path to your project.

### What this cron does

- It triggers Laravel's scheduler once every minute.
- Laravel checks scheduled tasks and runs `app:check-websites` every 15 minutes.

## Queue worker setup

If you configure email queuing, run a queue worker:

```bash
php artisan queue:work
```

### Current email configuration

This project is currently configured to use `MAIL_MAILER=log` in `.env`.
That means email content is not sent to real recipients; instead, it is written to `storage/logs/laravel.log` for debugging.

The default mailer is defined in `config/mail.php` as:

```php
'default' => env('MAIL_MAILER', 'log'),
```

## Notes on email

- The mail class sends a notification when a website transitions from up to down.
- HTML and plain-text views are available in `resources/views/emails`.
- Use a real mail driver in `.env` for production, for example `smtp`.
- To enable real delivery, change `MAIL_MAILER=log` to a production driver and set the relevant host/username/password values.

## Troubleshooting

### Vite plugin error

If you see a `.vue` parse error, ensure `@vitejs/plugin-vue` is installed and `vite.config.js` includes:

```js
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [
    laravel({ ... }),
    vue(),
    tailwindcss(),
  ],
})
```

### Common checks

- Ensure the backend server is running: `php artisan serve`
- Ensure the dev server is running for hot reload: `npm run dev`
- Run `php artisan migrate` if tables are missing
- Run `php artisan config:clear` and `php artisan cache:clear` after changing config

## Summary

This project is a complete uptime monitoring system with backend scheduling, email alerts, and a Vue-powered dashboard. The README includes setup, running, cron configuration, and project explanation so you can present the work clearly.
