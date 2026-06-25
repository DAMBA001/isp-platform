<?php

namespace Tests\Feature;

use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_ok(): void
    {
        $this->get(route('health'))
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'app' => config('app.name'),
                'environment' => app()->environment(),
            ])
            ->assertJsonStructure([
                'status',
                'app',
                'environment',
                'timestamp',
            ]);
    }

    public function test_macho_check_command_runs_without_exposing_secrets(): void
    {
        config([
            'app.key' => 'base64:testing-readiness-key',
            'services.mikrotik.scanner_mode' => 'mock',
            'services.mikrotik.python_binary' => 'python',
        ]);

        Plan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'monthly_price' => 50000,
            'currency' => 'UGX',
            'max_sites' => 1,
            'max_mikrotiks' => 1,
            'max_aps' => 20,
            'supports_continuous_monitoring' => false,
            'supports_alerts' => false,
            'supports_reports' => false,
            'is_active' => true,
        ]);

        $exitCode = Artisan::call('macho:check');
        $output = Artisan::output();

        $this->assertSame(0, $exitCode);
        $this->assertStringContainsString('[PASS] APP_KEY is configured.', $output);
        $this->assertStringContainsString('[PASS] Database connection works.', $output);
        $this->assertStringContainsString('[PASS] Required table exists: plans.', $output);
        $this->assertStringContainsString('[PASS] Route exists for public landing page.', $output);
        $this->assertStringContainsString('[PASS] Route exists for guided setup.', $output);
        $this->assertStringNotContainsString('testing-readiness-key', $output);
        $this->assertStringNotContainsString('DB_PASSWORD', $output);
    }

    public function test_env_example_contains_scanner_and_deployment_keys(): void
    {
        $envExample = file_get_contents(base_path('.env.example'));

        foreach ([
            'APP_NAME',
            'APP_ENV',
            'APP_KEY',
            'APP_DEBUG',
            'APP_URL',
            'DB_CONNECTION',
            'SESSION_DRIVER',
            'CACHE_STORE',
            'QUEUE_CONNECTION',
            'MIKROTIK_SCANNER_MODE',
            'PYTHON_BINARY',
            'LOG_CHANNEL',
            'MAIL_MAILER',
        ] as $key) {
            $this->assertStringContainsString($key . '=', $envExample);
        }
    }

    public function test_deployment_docs_and_readme_exist(): void
    {
        $this->assertFileExists(base_path('README.md'));
        $this->assertFileExists(base_path('docs/DEPLOYMENT.md'));

        $this->assertStringContainsString('MACHO APP', file_get_contents(base_path('README.md')));
        $this->assertStringContainsString('php artisan macho:check', file_get_contents(base_path('docs/DEPLOYMENT.md')));
        $this->assertStringContainsString('php artisan macho:run-monitoring-scans', file_get_contents(base_path('docs/DEPLOYMENT.md')));
    }

    public function test_production_and_github_checklists_exist(): void
    {
        $productionChecklist = base_path('docs/PRODUCTION_CHECKLIST.md');
        $githubChecklist = base_path('docs/GITHUB_PUSH_CHECKLIST.md');

        $this->assertFileExists($productionChecklist);
        $this->assertFileExists($githubChecklist);
        $this->assertStringContainsString('php artisan migrate --force', file_get_contents($productionChecklist));
        $this->assertStringContainsString('dedicated least-privilege read-only MikroTik credentials', file_get_contents($productionChecklist));
        $this->assertStringContainsString('git status --short', file_get_contents($githubChecklist));
        $this->assertStringContainsString('.env', file_get_contents($githubChecklist));
    }

    public function test_demo_and_showcase_documents_exist_and_mark_credentials_as_demo_only(): void
    {
        foreach ([
            'docs/DEMO_SCRIPT.md',
            'docs/PRODUCT_ONE_PAGER.md',
            'docs/SCREENSHOT_CHECKLIST.md',
            'docs/CUSTOMER_PITCH.md',
            'docs/INVESTOR_PITCH.md',
        ] as $path) {
            $this->assertFileExists(base_path($path));
        }

        $demoScript = file_get_contents(base_path('docs/DEMO_SCRIPT.md'));
        $this->assertStringContainsString('local/demo-only', $demoScript);
        $this->assertStringContainsString('/scanner-readiness', $demoScript);
        $this->assertStringContainsString('Read-only', file_get_contents(base_path('docs/PRODUCT_ONE_PAGER.md')));
    }
}
