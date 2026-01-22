# SmartTasker

A lightweight task automation microservice built with Laravel. Create, run, schedule and monitor shell-based tasks via REST API and artisan scheduler.

## Features
- CRUD tasks via API
- Run tasks on-demand via API
- Scheduler command to run due tasks automatically
- last_run_at tracking
- Unit & feature tests included

## Quick start
1. Clone repository
2. Copy `.env.example` to `.env` and set DB credentials
3. `composer install`
4. `php artisan key:generate`
5. `php artisan session:table`
6. `php artisan migrate`
7. `php artisan serve`

## Tests
```
php artisan test
# or
vendor/bin/phpunit
```
## Documentation
Swagger API Document
```
php artisan l5-swagger:generate

http://localhost:8000/api/documentation
```

## Scheduler
Add to crontab to run every minute:
```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Notes
- Replace simple `isDue()` with a proper cron parser (e.g. dragonmantank/cron-expression) for production.
- Consider storing execution logs and using queue jobs for long-running tasks.
- Add auth (Sanctum/Passport) for secured API.
