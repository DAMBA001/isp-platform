<?php

namespace App\Services;

use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ProductionSmokeTestService
{
    public function __construct(
        private readonly DeploymentReadinessService $deploymentReadiness,
        private readonly Migrator $migrator
    ) {
    }

    public function evaluate(): array
    {
        $deployment = $this->deploymentReadiness->evaluate();
        $checks = [
            $this->check('app_boots', 'pass', 'Application boots', 'Laravel booted and resolved this smoke-test service.', null),
            $this->configCacheCheck(),
            $this->routeCheck('health_route', 'health', '/health route'),
            $this->routeCheck('push_snapshot_route', 'api.mikrotik.snapshots.store', 'push snapshot API route'),
            $this->databaseCheck(),
            $this->migrationsCheck(),
            $this->writablePathCheck('storage_writable', storage_path(), 'storage path'),
            $this->writablePathCheck('cache_writable', base_path('bootstrap/cache'), 'bootstrap/cache path'),
            $this->queueConnectionCheck(),
            $this->schedulerCommandCheck(),
            $this->deploymentReadinessCheck($deployment),
            $this->debugCheck(),
            $this->environmentCheck(),
            $this->buildAssetsCheck(),
            $this->scannerReadinessCommandCheck(),
        ];

        return [
            'status' => $this->overallStatus($checks),
            'checks' => $checks,
            'recommendations' => $this->recommendations($checks),
            'deployment_readiness_status' => $deployment['status'],
            'deployment_next_action' => $deployment['next_action'],
            'local_only' => true,
        ];
    }

    private function configCacheCheck(): array
    {
        if (app()->configurationIsCached()) {
            return $this->check('config_cache', 'pass', 'Config cache present', 'Laravel configuration is cached.', null);
        }

        return $this->check('config_cache', 'warn', 'Config cache not detected', 'Configuration is not cached. This is normal locally, but production should usually run config:cache.', 'Run php artisan config:cache during production deployment after .env is complete.');
    }

    private function routeCheck(string $key, string $routeName, string $title): array
    {
        if (Route::has($routeName)) {
            return $this->check($key, 'pass', ucfirst($title) . ' exists', 'Route "' . $routeName . '" is registered.', null);
        }

        return $this->check($key, 'fail', ucfirst($title) . ' missing', 'Route "' . $routeName . '" is not registered.', 'Restore the required route before production deployment.');
    }

    private function databaseCheck(): array
    {
        try {
            DB::connection()->getPdo();
        } catch (Throwable) {
            return $this->check('database', 'fail', 'Database unreachable', 'The configured database connection could not be opened.', 'Verify production DB_* settings and credentials on the host.');
        }

        return $this->check('database', 'pass', 'Database reachable', 'The configured database connection opened successfully.', null);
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

    private function writablePathCheck(string $key, string $path, string $title): array
    {
        if (is_dir($path) && is_writable($path)) {
            return $this->check($key, 'pass', ucfirst($title) . ' writable', $title . ' is present and writable.', null);
        }

        if (is_dir($path)) {
            return $this->check($key, 'fail', ucfirst($title) . ' not writable', $title . ' exists but is not writable.', 'Fix ownership and permissions on the production host.');
        }

        return $this->check($key, 'fail', ucfirst($title) . ' missing', $title . ' does not exist.', 'Create the required directory and set safe writable permissions.');
    }

    private function queueConnectionCheck(): array
    {
        $connection = (string) config('queue.default');

        if ($connection === '') {
            return $this->check('queue_connection', 'warn', 'Queue connection unset', 'QUEUE_CONNECTION is not clearly configured.', 'Choose a production queue connection before deployment.');
        }

        return $this->check('queue_connection', 'pass', 'Queue connection configured', 'QUEUE_CONNECTION is set to ' . $connection . '.', null);
    }

    private function schedulerCommandCheck(): array
    {
        $consoleRoutes = $this->consoleRoutes();

        if (str_contains($consoleRoutes, "Schedule::command('macho:run-pull-monitoring")) {
            return $this->check('scheduler_command', 'pass', 'Scheduler command registered', 'routes/console.php schedules MACHO APP background work.', null);
        }

        return $this->check('scheduler_command', 'warn', 'Scheduler command not detected', 'Could not detect the expected scheduled pull-monitoring command.', 'Review routes/console.php before production deployment.');
    }

    private function deploymentReadinessCheck(array $deployment): array
    {
        if ($deployment['status'] === 'ready') {
            return $this->check('deployment_readiness', 'pass', 'Public HTTPS readiness passed', 'Deployment readiness reports ready.', null);
        }

        return $this->check('deployment_readiness', $deployment['status'] === 'warning' ? 'warn' : 'fail', 'Public HTTPS readiness not ready', 'Deployment readiness reports ' . $deployment['status'] . '.', $deployment['next_action'] ?? 'Review public HTTPS deployment readiness.');
    }

    private function debugCheck(): array
    {
        if (! (bool) config('app.debug')) {
            return $this->check('app_debug', 'pass', 'APP_DEBUG false', 'Debug mode is disabled.', null);
        }

        return $this->check('app_debug', 'fail', 'APP_DEBUG enabled', 'APP_DEBUG must be false before public deployment.', 'Set APP_DEBUG=false on the deployed host.');
    }

    private function environmentCheck(): array
    {
        if (app()->environment('production')) {
            return $this->check('app_env', 'pass', 'APP_ENV production', 'APP_ENV is production.', null);
        }

        return $this->check('app_env', 'warn', 'APP_ENV is not production', 'Current APP_ENV is ' . app()->environment() . '.', 'Set APP_ENV=production on the deployed host.');
    }

    private function buildAssetsCheck(): array
    {
        if (is_file(public_path('build/manifest.json'))) {
            return $this->check('build_assets', 'pass', 'Build assets present', 'public/build/manifest.json exists.', null);
        }

        return $this->check('build_assets', 'warn', 'Build assets not detected', 'public/build/manifest.json was not found.', 'Run npm ci and npm run build during production deployment.');
    }

    private function scannerReadinessCommandCheck(): array
    {
        if (str_contains($this->consoleRoutes(), "'macho:scanner-check'")) {
            return $this->check('scanner_readiness_command', 'pass', 'Scanner readiness command exists', 'macho:scanner-check is registered but was not run by this smoke test.', null);
        }

        return $this->check('scanner_readiness_command', 'warn', 'Scanner readiness command not detected', 'macho:scanner-check was not found in routes/console.php.', 'Review scanner readiness tooling before enabling pull scans.');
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

    private function consoleRoutes(): string
    {
        return is_file(base_path('routes/console.php'))
            ? (file_get_contents(base_path('routes/console.php')) ?: '')
            : '';
    }

    private function check(string $key, string $status, string $title, string $message, ?string $recommendation): array
    {
        return compact('key', 'status', 'title', 'message', 'recommendation');
    }
}
