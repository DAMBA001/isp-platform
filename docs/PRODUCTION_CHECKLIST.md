# MACHO APP Production Checklist

Use this checklist before each production deployment. It is intentionally operational and read-only; never store secrets in this repository.

## Environment and application

- [ ] Copy `.env.example` to a server-local `.env`; do not commit `.env`.
- [ ] Set `APP_ENV=production`, `APP_DEBUG=false`, a production `APP_URL`, and a generated `APP_KEY`.
- [ ] Configure production database, mail, session, cache, queue, and log settings.
- [ ] Run `composer install --no-dev --optimize-autoloader`, `npm install`, and `npm run build`.
- [ ] Run `php artisan key:generate` only for a newly created environment.
- [ ] Run `php artisan migrate --force` and `php artisan db:seed --class=PlanSeeder --force`.
- [ ] Run `php artisan storage:link` if public storage is used.
- [ ] Build caches with `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache`.
- [ ] Run `php artisan macho:check` and confirm the health endpoint responds at `/health`.

## Queues, scheduler, backups, and HTTPS

- [ ] Run a supervised queue worker when `QUEUE_CONNECTION=database`.
- [ ] Configure `php artisan schedule:run` every minute for monitoring.
- [ ] Serve the Laravel `public` directory over HTTPS and restrict server/database administration access.
- [ ] Confirm writable storage/cache/log directories and retention or rotation for logs.
- [ ] Back up the database and persistent storage, and test restore procedures.

## Scanner safety

- [ ] Keep `MIKROTIK_SCANNER_MODE=mock` until real field readiness is complete.
- [ ] For real mode, install Python and Paramiko for the configured `PYTHON_BINARY`.
- [ ] Run `php artisan macho:scanner-check` before enabling real mode.
- [ ] Use dedicated least-privilege read-only MikroTik credentials only.
- [ ] Prefer private routing or VPN access; avoid public SSH exposure where possible.
- [ ] Confirm no scanner command writes or configures customer routers.

## Security and account operations

- [ ] Review owner/admin/technician/viewer assignments and remove stale users.
- [ ] Verify public landing pages expose product copy only; dashboard and setup remain protected.
- [ ] Do not seed the demo account in production except an intentional isolated sandbox.
- [ ] The `demo@macho.test` / `password` credentials are local/demo-only and never production credentials.
