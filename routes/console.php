<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use App\Services\MonitoringService;
use App\Models\Plan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('macho:run-monitoring-scans', function (MonitoringService $monitoring) {
    $summary = $monitoring->runDueScans(fn (string $line) => $this->line($line));

    $this->info(
        'Monitoring scans complete. Scanned: ' . $summary['scanned']
        . ', failed: ' . $summary['failed']
        . ', skipped: ' . $summary['skipped'] . '.'
    );
})->purpose('Run due MACHO APP continuous monitoring scans');

Artisan::command('macho:check', function () {
    $failures = 0;

    $pass = function (string $message): void {
        $this->info('[PASS] ' . $message);
    };

    $warn = function (string $message): void {
        $this->warn('[WARN] ' . $message);
    };

    $fail = function (string $message) use (&$failures): void {
        $failures++;
        $this->error('[FAIL] ' . $message);
    };

    if (filled(config('app.key')) && ! str_contains((string) config('app.key'), 'GENERATE_WITH_ARTISAN_KEY_GENERATE')) {
        $pass('APP_KEY is configured.');
    } else {
        $fail('APP_KEY is missing or still a placeholder. Run php artisan key:generate.');
    }

    try {
        DB::connection()->getPdo();
        $pass('Database connection works.');
    } catch (Throwable $exception) {
        $fail('Database connection failed. Check DB_* environment values.');
    }

    $scannerMode = config('services.mikrotik.scanner_mode', 'mock');
    if (in_array($scannerMode, ['mock', 'real'], true)) {
        $pass('MikroTik scanner mode is ' . $scannerMode . '.');
    } else {
        $fail('MIKROTIK_SCANNER_MODE must be mock or real.');
    }

    if ($scannerMode === 'real') {
        if (filled(config('services.mikrotik.python_binary'))) {
            $pass('Python binary is configured for real scanner mode.');
        } else {
            $fail('PYTHON_BINARY is required when MIKROTIK_SCANNER_MODE=real.');
        }

        if (is_file(base_path('scanner/mikrotik_scanner.py'))) {
            $pass('Read-only MikroTik scanner script exists.');
        } else {
            $fail('scanner/mikrotik_scanner.py is missing.');
        }
    } else {
        $warn('Real scanner checks skipped because scanner mode is mock.');
    }

    try {
        if (Plan::active()->exists()) {
            $pass('Active plans exist.');
        } else {
            $fail('No active plans found. Run php artisan db:seed --class=PlanSeeder.');
        }
    } catch (Throwable $exception) {
        $fail('Could not check plans. Run migrations first.');
    }

    foreach ([storage_path('app'), storage_path('framework'), storage_path('logs'), base_path('bootstrap/cache')] as $path) {
        if (is_dir($path) && is_writable($path)) {
            $pass($path . ' is writable.');
        } elseif (is_dir($path)) {
            $fail($path . ' exists but is not writable.');
        } else {
            $fail($path . ' is missing.');
        }
    }

    if ($failures > 0) {
        $this->error('MACHO APP readiness check finished with ' . $failures . ' failure(s).');

        return 1;
    }

    $this->info('MACHO APP readiness check passed.');

    return 0;
})->purpose('Check MACHO APP deployment readiness');

Schedule::command('macho:run-monitoring-scans')->everyMinute();
