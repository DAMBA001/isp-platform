<?php

namespace App\Services;

use App\Http\Controllers\MikrotikPushSnapshotController;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use ReflectionMethod;
use Throwable;

class DeploymentReadinessService
{
    public function __construct(
        private readonly PushMonitoringReadinessService $pushReadiness,
        private readonly Migrator $migrator
    ) {
    }

    public function evaluate(): array
    {
        $appUrl = (string) config('app.url');
        $url = $this->classifyPublicUrl($appUrl);

        $checks = [
            $this->appUrlConfiguredCheck($appUrl),
            $this->publicUrlCheck($url),
            $this->httpsCheck($url),
            $this->environmentCheck(),
            $this->debugCheck(),
            $this->databaseCheck(),
            $this->driverCheck('cache_driver', (string) config('cache.default'), ['array'], 'Cache driver'),
            $this->driverCheck('session_driver', (string) config('session.driver'), ['array', 'cookie'], 'Session driver'),
            $this->driverCheck('queue_connection', (string) config('queue.default'), ['sync'], 'Queue connection'),
            $this->schedulerRequirementCheck(),
            $this->queueWorkerRequirementCheck(),
            $this->storageLinkCheck(),
            $this->storageWritableCheck(),
            $this->buildAssetsCheck(),
            $this->healthRouteCheck(),
            $this->pushSnapshotRouteCheck(),
            $this->pushEndpointSecurityCheck(),
            $this->readinessCommandsCheck(),
            $this->pushRateLimitCheck(),
            $this->migrationsCheck(),
            $this->deploymentDocsCheck(),
            $this->backupRecommendationCheck(),
        ];

        return [
            'status' => $this->overallStatus($checks),
            'app_url' => $appUrl,
            'url' => $url,
            'checks' => $checks,
            'recommendations' => $this->recommendations($checks),
            'next_action' => $this->nextAction($checks),
            'production_checklist' => $this->productionChecklist(),
            'field_mikrotik_checklist' => $this->fieldMikrotikChecklist(),
            'local_only' => true,
        ];
    }

    public function classifyPublicUrl(string $url): array
    {
        $endpoint = $this->pushReadiness->classifyEndpoint($url);

        return [
            'url' => $url,
            'scheme' => $endpoint['scheme'],
            'host' => $endpoint['host'],
            'is_https' => $endpoint['is_https'],
            'is_http' => $endpoint['is_http'],
            'is_local_or_private' => $endpoint['is_local_or_private'],
            'is_public_https' => $endpoint['is_https'] && ! $endpoint['is_local_or_private'],
            'is_public_http' => $endpoint['is_http'] && ! $endpoint['is_local_or_private'],
            'reasons' => $endpoint['reasons'],
        ];
    }

    private function appUrlConfiguredCheck(string $appUrl): array
    {
        if (trim($appUrl) === '') {
            return $this->check('app_url_configured', 'fail', 'APP_URL missing', 'APP_URL is empty.', 'Set APP_URL to the deployed public HTTPS domain.');
        }

        return $this->check('app_url_configured', 'pass', 'APP_URL configured', 'APP_URL is present.', null);
    }

    private function publicUrlCheck(array $url): array
    {
        if ($url['is_local_or_private']) {
            return $this->check(
                'public_app_url',
                'fail',
                'Local/private APP_URL',
                implode(' ', $url['reasons']) . ' Local 127.0.0.1 is okay for development only. Field MikroTik requires public HTTPS.',
                'Deploy to public hosting, set APP_URL to the public HTTPS domain, then regenerate or rotate the push token from the deployed app.'
            );
        }

        return $this->check('public_app_url', 'pass', 'Public-looking APP_URL', 'APP_URL does not point to localhost, a private IP, or a local-only hostname.', null);
    }

    private function httpsCheck(array $url): array
    {
        if ($url['is_https']) {
            return $this->check('https', 'pass', 'HTTPS enabled', 'APP_URL uses HTTPS.', null);
        }

        if ($url['is_public_http']) {
            return $this->check('https', 'warn', 'Public URL is HTTP', 'APP_URL looks public but does not use HTTPS.', 'Enable a TLS certificate and set APP_URL to https://your-domain.');
        }

        return $this->check('https', 'fail', 'HTTPS required for field push', 'Production field MikroTik push monitoring needs an HTTPS endpoint.', 'Use a public HTTPS URL before copying RouterOS push scripts.');
    }

    private function environmentCheck(): array
    {
        $env = (string) config('app.env');

        if ($env === 'production') {
            return $this->check('app_env', 'pass', 'APP_ENV production', 'APP_ENV is production.', null);
        }

        return $this->check('app_env', 'warn', 'APP_ENV is not production', 'Current APP_ENV is ' . ($env ?: 'unset') . '. This is acceptable for development, but not for claiming production readiness.', 'Set APP_ENV=production on the deployed host.');
    }

    private function debugCheck(): array
    {
        if (! (bool) config('app.debug')) {
            return $this->check('app_debug', 'pass', 'APP_DEBUG false', 'Debug mode is disabled.', null);
        }

        return $this->check('app_debug', 'fail', 'APP_DEBUG enabled', 'APP_DEBUG must be false before public deployment.', 'Set APP_DEBUG=false on the deployed host.');
    }

    private function databaseCheck(): array
    {
        if (! filled(config('database.default'))) {
            return $this->check('database', 'fail', 'Database connection missing', 'No default database connection is configured.', 'Configure the production database outside Git.');
        }

        try {
            DB::connection()->getPdo();
        } catch (Throwable) {
            return $this->check('database', 'fail', 'Database unreachable', 'The configured database connection could not be opened.', 'Verify production DB_* settings and credentials on the host.');
        }

        return $this->check('database', 'pass', 'Database reachable', 'The configured database connection opened successfully.', null);
    }

    private function driverCheck(string $key, string $value, array $developmentValues, string $title): array
    {
        if ($value === '') {
            return $this->check($key, 'warn', $title . ' unset', $title . ' is not clearly configured.', 'Choose a production-appropriate driver before deployment.');
        }

        if (in_array($value, $developmentValues, true)) {
            return $this->check($key, 'warn', $title . ' needs review', $title . ' is set to ' . $value . ', which is usually development-only or limited for production.', 'Use a durable production driver where appropriate.');
        }

        return $this->check($key, 'pass', $title . ' configured', $title . ' is set to ' . $value . '.', null);
    }

    private function schedulerRequirementCheck(): array
    {
        return $this->check(
            'scheduler_requirement',
            'pass',
            'Scheduler requirement documented',
            'Production hosts should run: * * * * * php /path/to/artisan schedule:run',
            null
        );
    }

    private function queueWorkerRequirementCheck(): array
    {
        return $this->check(
            'queue_worker_requirement',
            'pass',
            'Queue worker requirement documented',
            'If QUEUE_CONNECTION is not sync, run a supervised queue worker on the host.',
            null
        );
    }

    private function storageLinkCheck(): array
    {
        $link = public_path('storage');

        if (is_link($link) || is_dir($link)) {
            return $this->check('storage_link', 'pass', 'Storage link present', 'public/storage exists.', null);
        }

        return $this->check('storage_link', 'warn', 'Storage link not detected', 'public/storage is not present. This is fine if no public uploads are used.', 'Run php artisan storage:link on the deployed host if reports or uploads need public storage.');
    }

    private function storageWritableCheck(): array
    {
        $paths = [
            storage_path(),
            storage_path('framework'),
            storage_path('logs'),
            base_path('bootstrap/cache'),
        ];

        $notWritable = array_values(array_filter($paths, fn (string $path) => ! is_dir($path) || ! is_writable($path)));

        if ($notWritable === []) {
            return $this->check('storage_writable', 'pass', 'Runtime paths writable', 'storage and bootstrap/cache paths are present and writable.', null);
        }

        return $this->check('storage_writable', 'fail', 'Runtime paths need permissions', count($notWritable) . ' required runtime path(s) are missing or not writable.', 'Fix ownership and permissions for storage and bootstrap/cache on the VPS.');
    }

    private function buildAssetsCheck(): array
    {
        if (is_file(public_path('build/manifest.json'))) {
            return $this->check('build_assets', 'pass', 'Build assets present', 'public/build/manifest.json exists.', null);
        }

        if (is_file(public_path('hot'))) {
            return $this->check('build_assets', 'warn', 'Vite dev server marker present', 'public/hot exists, which usually means local development assets.', 'Run npm run build before deployment.');
        }

        return $this->check('build_assets', 'warn', 'Build assets not detected', 'public/build/manifest.json was not found.', 'Run npm run build before deployment.');
    }

    private function pushSnapshotRouteCheck(): array
    {
        $route = Route::getRoutes()->getByName('api.mikrotik.snapshots.store');

        if (! $route) {
            return $this->check('push_snapshot_route', 'fail', 'Push snapshot API route missing', 'The named push snapshot route was not found.', 'Restore POST /api/v1/mikrotik/{mikrotikDevice}/snapshots before field push monitoring.');
        }

        $isPost = in_array('POST', $route->methods(), true);
        $isExpectedUri = $route->uri() === 'api/v1/mikrotik/{mikrotikDevice}/snapshots';

        if ($isPost && $isExpectedUri) {
            return $this->check('push_snapshot_route', 'pass', 'Push snapshot API route exists', 'POST /api/v1/mikrotik/{mikrotikDevice}/snapshots is registered.', null);
        }

        return $this->check('push_snapshot_route', 'warn', 'Push snapshot API route changed', 'The route exists but its method or URI differs from the field script expectation.', 'Review generated RouterOS scripts after deployment.');
    }

    private function healthRouteCheck(): array
    {
        if (Route::has('health')) {
            return $this->check('health_route', 'pass', 'Health route exists', 'GET /health is registered for safe public uptime checks.', null);
        }

        return $this->check('health_route', 'fail', 'Health route missing', 'GET /health was not found.', 'Restore the safe public health route before deployment.');
    }

    private function pushEndpointSecurityCheck(): array
    {
        try {
            $method = new ReflectionMethod(MikrotikPushSnapshotController::class, 'store');
            $source = file_get_contents((string) $method->getFileName()) ?: '';
        } catch (Throwable) {
            return $this->check('push_endpoint_security', 'fail', 'Push endpoint security unreadable', 'Could not inspect the push snapshot controller.', 'Review token authentication before public deployment.');
        }

        $route = Route::getRoutes()->getByName('api.mikrotik.snapshots.store');
        $middleware = $route ? $route->gatherMiddleware() : [];
        $hasWebAuth = collect($middleware)->contains(fn (string $name) => str_starts_with($name, 'auth'));
        $hasTokenAuth = str_contains($source, 'requestToken') && str_contains($source, 'Hash::check');
        $rejectsDisabledPush = str_contains($source, 'push_enabled') && str_contains($source, '403');
        $rejectsInvalidToken = str_contains($source, 'Unauthorized') && str_contains($source, '401');

        if ($hasTokenAuth && $rejectsDisabledPush && $rejectsInvalidToken && ! $hasWebAuth) {
            return $this->check('push_endpoint_security', 'pass', 'Push endpoint token checks present', 'The endpoint uses per-device token validation, rejects disabled push, rejects invalid tokens, and does not require web auth.', null);
        }

        return $this->check('push_endpoint_security', 'fail', 'Push endpoint security needs review', 'One or more expected local token-auth safety checks were not detected.', 'Review disabled-push, invalid-token, and API auth behavior before exposing the route.');
    }

    private function readinessCommandsCheck(): array
    {
        $required = ['macho:push-readiness', 'macho:field-trial-readiness', 'macho:deployment-readiness', 'macho:production-smoke-test'];
        $consoleRoutes = is_file(base_path('routes/console.php'))
            ? (file_get_contents(base_path('routes/console.php')) ?: '')
            : '';
        $missing = array_values(array_filter($required, fn (string $command) => ! str_contains($consoleRoutes, "'" . $command)));

        if ($missing === []) {
            return $this->check('readiness_commands', 'pass', 'Readiness commands exist', 'Deployment, production smoke, push, and field-trial readiness commands are registered.', null);
        }

        return $this->check('readiness_commands', 'fail', 'Readiness command missing', 'Missing: ' . implode(', ', $missing) . '.', 'Restore the missing local diagnostic command(s).');
    }

    private function pushRateLimitCheck(): array
    {
        $route = Route::getRoutes()->getByName('api.mikrotik.snapshots.store');
        $middleware = $route ? $route->gatherMiddleware() : [];
        $hasThrottle = collect($middleware)->contains(fn (string $name) => str_starts_with($name, 'throttle'));

        if ($hasThrottle) {
            return $this->check('push_rate_limit', 'pass', 'Push API rate limiting present', 'The push snapshot route has throttle middleware.', null);
        }

        return $this->check('push_rate_limit', 'warn', 'Push API rate limiting recommended', 'No throttle middleware was detected on the push snapshot route.', 'Add a conservative API throttle before broad public rollout, or enforce equivalent edge rate limiting.');
    }

    private function migrationsCheck(): array
    {
        try {
            if (! Schema::hasTable('migrations')) {
                return $this->check('migrations', 'warn', 'Migration table not detected', 'The migrations table is missing or not reachable.', 'Run php artisan migrate --force on the deployed host.');
            }

            $files = $this->migrator->getMigrationFiles(database_path('migrations'));
            $ran = $this->migrator->getRepository()->getRan();
            $pending = array_diff(array_keys($files), $ran);
        } catch (Throwable) {
            return $this->check('migrations', 'warn', 'Migration status not safely detectable', 'Could not compare migration files with the migrations table.', 'Run php artisan migrate:status before production cutover.');
        }

        if ($pending === []) {
            return $this->check('migrations', 'pass', 'Migrations appear current', 'No pending migration files were detected locally.', null);
        }

        return $this->check('migrations', 'warn', 'Pending migrations detected', count($pending) . ' migration(s) appear pending.', 'Run php artisan migrate --force on the deployed host.');
    }

    private function deploymentDocsCheck(): array
    {
        $required = [
            'docs/VPS_PRODUCTION_DEPLOYMENT_RUNBOOK.md',
            'docs/PRODUCTION_ENV_CHECKLIST.md',
            'docs/PUBLIC_HTTPS_DEPLOYMENT_READINESS.md',
        ];
        $missing = array_values(array_filter($required, fn (string $path) => ! is_file(base_path($path))));

        if ($missing === []) {
            return $this->check('deployment_docs', 'pass', 'Deployment docs present', 'VPS runbook, production environment checklist, and public HTTPS readiness docs are present.', null);
        }

        return $this->check('deployment_docs', 'warn', 'Deployment docs incomplete', 'Missing: ' . implode(', ', $missing) . '.', 'Complete production deployment documentation before VPS handoff.');
    }

    private function backupRecommendationCheck(): array
    {
        return $this->check(
            'backup_recommendation',
            'pass',
            'Backup plan documented',
            'Production checklist includes database, uploaded/storage assets, and environment-file backup reminders.',
            null
        );
    }

    private function overallStatus(array $checks): string
    {
        if (collect($checks)->contains(fn (array $check) => $check['status'] === 'fail')) {
            return 'not_ready';
        }

        if (collect($checks)->contains(fn (array $check) => $check['status'] === 'warn')) {
            return 'warning';
        }

        return 'ready';
    }

    private function recommendations(array $checks): array
    {
        return collect($checks)
            ->pluck('recommendation')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function nextAction(array $checks): string
    {
        $next = collect($checks)
            ->first(fn (array $check) => in_array($check['status'], ['fail', 'warn'], true) && $check['recommendation']);

        return $next['recommendation'] ?? 'Open the deployed site page, confirm public HTTPS readiness, rotate the push token, and copy the endpoint from the deployed app.';
    }

    private function productionChecklist(): array
    {
        return [
            'Choose public hosting, VPS, or platform.',
            'Point a domain or subdomain to the app.',
            'Enable an HTTPS certificate.',
            'Configure production .env outside Git.',
            'Set APP_ENV=production.',
            'Set APP_DEBUG=false.',
            'Set APP_URL=https://your-domain.',
            'Configure the database.',
            'Run php artisan migrate --force.',
            'Run npm run build.',
            'Configure a queue worker if needed.',
            'Configure Laravel scheduler cron: * * * * * php /path/to/artisan schedule:run.',
            'Configure backups.',
            'Confirm logs are writable.',
            'Confirm storage symlink if used.',
            'Confirm the push endpoint is reachable.',
        ];
    }

    private function fieldMikrotikChecklist(): array
    {
        return [
            'Open the deployed site page.',
            'Confirm readiness says public HTTPS ready.',
            'Rotate or generate the push token after deployment.',
            'Copy the RouterOS script from the deployed app.',
            'Start with the heartbeat script.',
            'Verify the first push snapshot.',
            'Only then add a manual MikroTik scheduler.',
        ];
    }

    private function check(string $key, string $status, string $title, string $message, ?string $recommendation): array
    {
        return compact('key', 'status', 'title', 'message', 'recommendation');
    }
}
