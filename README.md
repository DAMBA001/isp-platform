# MACHO APP

MACHO APP helps ISP operators manage MikroTik gateways, scan for access points, confirm AP inventory, build AP chains, detect likely fault paths, monitor sites, review alerts, export reports, and manage team access by role.

## Current Features

- Breeze authentication with account/team scoping.
- Sites and MikroTik gateway management.
- Mock Scan for APs for local development.
- Real read-only MikroTik scanner foundation.
- Scan results, confirmed AP inventory, and ignore/confirm workflows.
- AP Chain Builder and fault detection.
- Scan history, activity timeline, alerts, billing/plan limits, onboarding, continuous monitoring, reports/CSV exports, visual network maps, team members, and role-based access.

## Local Setup With Laragon / Git Bash

From the project directory:

```bash
cd /c/laragon/www/macho-app
composer install
npm install
cp .env.example .env
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan key:generate
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan migrate
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan db:seed --class=PlanSeeder
npm run dev
```

Use this PHP binary on this machine:

```bash
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe
```

## Common Commands

```bash
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan serve
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan migrate
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan test
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan macho:check
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan macho:run-monitoring-scans
```

Clear local caches:

```bash
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan config:clear
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan route:clear
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan view:clear
```

## Scanner Modes

Mock mode is the default and is safest for local development:

```env
MIKROTIK_SCANNER_MODE=mock
PYTHON_BINARY=python
```

Real scanner mode requires Python and Paramiko:

```bash
python -m pip install paramiko
```

Then set:

```env
MIKROTIK_SCANNER_MODE=real
PYTHON_BINARY=python
```

Real scanner mode is read-only and must not be extended with MikroTik write/configuration commands.

## Testing

Run the full test suite:

```bash
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan test
```

Focused examples:

```bash
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan test tests/Feature/SecurityHardeningTest.php
/c/laragon/bin/php/php-8.3.30-Win32-vs16-x64/php.exe artisan test tests/Feature/ReportTest.php
```

## Deployment

See [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).
