# Bangla News deployment on InMotion cPanel

## Requirements

- PHP 8.2 or 8.3; enable `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, `ctype`, `json`, `tokenizer`, and `zip`.
- MySQL database, user, and password created in cPanel.

## Deploy

1. Run `npm run build` locally and upload the complete project, including `public/build`.
2. Set the domain document root to the project's `public` directory. If cPanel cannot set it, put a small public entry-point in `public_html` that requires the project `public/index.php`.
3. Copy `.env.example` to `.env`, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`, and the `DB_*` values from cPanel.
4. From the cPanel terminal run:

   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. Set writable permissions for `storage` and `bootstrap/cache` (normally 775).
6. Add a cPanel cron job every minute for scheduled publishing and other Laravel tasks:

   ```bash
   * * * * * /usr/local/bin/php /home/CPANEL_USER/path-to-project/artisan schedule:run >> /dev/null 2>&1
   ```

## Backups

Back up the MySQL database daily and retain a separate copy of `storage/app/public` (post images, advertisements, e-paper covers, and PDFs). Test restoration before relying on a backup plan.
