# Public HTTPS Deployment Readiness

Sprint 47 prepares MACHO APP / RouterWatch Pro for a public HTTPS deployment check before field push monitoring. It does not deploy the app, configure DNS, install RouterOS scripts, run physical scans, contact MikroTiks, or change `.env`.

## Local Diagnostic Command

Run:

```bash
php artisan macho:deployment-readiness
```

For structured output:

```bash
php artisan macho:deployment-readiness --json
```

The command only inspects local Laravel configuration, routes, migration state, build artifacts, and documented production requirements. It must not print secrets, token hashes, decrypted values, or real provider credentials.

## Before Deployment

- Choose public hosting, VPS, or platform.
- Point a domain or subdomain to the app.
- Enable an HTTPS certificate.
- Configure production `.env` outside Git.
- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Set `APP_URL=https://your-domain`.
- Configure the database.
- Run `php artisan migrate --force`.
- Run `npm run build`.
- Configure a queue worker if needed.
- Configure Laravel scheduler cron: `* * * * * php /path/to/artisan schedule:run`.
- Configure backups.
- Confirm logs are writable.
- Confirm `php artisan storage:link` if public storage is used.
- Confirm `POST /api/v1/mikrotik/{mikrotikDevice}/snapshots` is reachable on the deployed HTTPS domain.

## Before Field MikroTik

- Open the deployed site page.
- Confirm public HTTPS deployment readiness is ready or only has reviewed warnings.
- Rotate or generate the push token after deployment.
- Copy the RouterOS script from the deployed app, not from `127.0.0.1`.
- Start with the heartbeat script.
- Verify the first push snapshot in MACHO APP.
- Only then add a manual MikroTik scheduler.

## Safety Notes

- Local `127.0.0.1` and private LAN APP_URL values are development-only.
- A field MikroTik cannot post to a developer laptop localhost URL.
- Do not expose passwords, push tokens, token hashes, or decrypted secrets in diagnostics.
- Do not send real external email, SMS, or webhooks during readiness checks.
- Keep all RouterOS script installation and scheduler actions manual and operator-reviewed.
