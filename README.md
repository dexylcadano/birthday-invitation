# ICON / AFTER DARK

A Laravel 13 birthday invitation and RSVP application with an original 1980s pop-editorial visual direction. It includes a public interactive invitation, celebrant portrait upload and positioning, an administrator studio, guest and RSVP management, customizable questions, CSV export, queued invitation email, and repeatable reminder schedules.

## Included

- Responsive animated invitation with an opening screen, countdown, venue, dress code, program flow, and RSVP form
- Custom celebrant image upload with horizontal position, vertical position, zoom, and alt text controls
- Password-protected administration studio
- Editable event information, program items, RSVP questions, guest list, and reminder rules
- Personalized guest links and signed unsubscribe links
- RSVP answers stored in MySQL and exportable as CSV
- Database-backed queues and duplicate-safe scheduled reminders
- Email delivery log with queued, sent, and failed states
- Accessibility support, keyboard-visible focus, and reduced-motion behavior

The design is inspired by pop-editorial staging and reinvention. It does not include or imply endorsement by Madonna, and it does not ship copyrighted celebrity photography, logos, or music.

## Requirements

- PHP 8.3 or newer with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, and `gd`
- Composer
- MySQL 8 or a compatible MariaDB release
- Node.js 18 or newer and npm

## Local setup with Laragon

The repository is already configured for the local database `madonna_birthday_invitation` and the Laragon URL `http://madonna-birthday-invitation.test`.

```bash
composer install
npm install
npm run build
php artisan migrate --seed
php artisan storage:link
```

If the database does not exist yet:

```sql
CREATE DATABASE madonna_birthday_invitation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

The seeded local administrator is:

- Email: `admin@invitation.test`
- Password: `ChangeMe123!`

Change `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env`, then run `php artisan db:seed` before a real deployment. Never keep the sample password in production.

## Email delivery

Local development uses Laravel's `log` mailer, so emails are written to `storage/logs/laravel.log`. Configure a transactional provider in `.env` for production, for example SMTP, Resend, Postmark, Amazon SES, Mailgun, or Brevo.

Run the queue worker continuously so invitation and reminder jobs are delivered:

```bash
php artisan queue:work --tries=3
```

## Reminder schedule

The host can create weekly rules or rules that run a specified number of days before the event. Laravel checks the rules hourly and records a unique key for each guest, rule, and date so a reminder is not sent twice.

For local development:

```bash
php artisan schedule:work
```

For production, configure the server to run Laravel's scheduler every minute:

```cron
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

The scheduler and queue worker are both required for automatic email delivery.

## Testing

Tests use the separate MySQL database `madonna_birthday_invitation_test` so application data is not touched.

```bash
php artisan test
```

## Production checklist

- Set `APP_ENV=production`, `APP_DEBUG=false`, and the final HTTPS `APP_URL`
- Replace the seeded administrator password
- Configure production MySQL credentials and a transactional mail provider
- Use persistent public storage or an S3-compatible disk for uploaded portraits
- Run `php artisan migrate --force`, `php artisan storage:link`, `php artisan queue:work`, and the scheduler
- Set up HTTPS, backups, queue monitoring, and database backups
- Review the privacy notice and email consent language for the host's jurisdiction
