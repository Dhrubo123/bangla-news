# Trash Management deployment

## Before upload

1. Export the live MySQL database from phpMyAdmin.
2. Download a backup of `storage/app/public`.
3. Do not upload or replace `.env`, the database, or `storage/app/public`.

## Upload

Extract this package into the Laravel project root so its `app`, `config`,
`database`, `resources`, `routes`, and `public` folders merge with the existing
folders. The package contains code and compiled frontend assets only.

## Commands

Run from the Laravel project root:

```bash
ea-php83 artisan migrate --force
ea-php83 artisan optimize:clear
ea-php83 artisan config:cache
ea-php83 artisan route:cache
ea-php83 artisan view:cache
```

Do not run `migrate:fresh`, `db:wipe`, `db:seed`, or `php artisan test` on live.

## Scheduler

Add one cPanel cron job that runs every minute:

```bash
cd /home/n8a2e96/public_html/banglanews.w3xplorers.com && ea-php83 artisan schedule:run >> /dev/null 2>&1
```

Laravel checks the schedule every minute. The Trash purge itself runs once per
day and permanently deletes only private Trash copies whose 30-day expiry has
passed.
