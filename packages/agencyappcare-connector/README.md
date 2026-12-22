# AgencyAppCare Connector for Laravel

Read-only health reporting for AgencyAppCare. It sends versions, queue status,
failed jobs, scheduler last run, disk usage and database state. It never changes
your app and collects no business data (no users, orders or content).

## Install
```bash
composer require agencyappcare/connector
```
Add to `.env`:
```
AGENCYAPPCARE_ENDPOINT=https://your-agencyappcare.example
AGENCYAPPCARE_TOKEN=your-app-secret-token
```
Schedule it in `routes/console.php` (or Kernel):
```php
Schedule::command('agencyappcare:report')->everyFiveMinutes();
```
Or run manually: `php artisan agencyappcare:report`
