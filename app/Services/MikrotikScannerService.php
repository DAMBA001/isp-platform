<?php

namespace App\Services;

use App\Models\MikrotikDevice;
use Symfony\Component\Process\Process;

class MikrotikScannerService
{
    public function __construct(private MikrotikScanParserService $parser)
    {
    }

    public function testConnection(MikrotikDevice $device): array
    {
        return $this->runReadOnlyScanner($device);
    }

    public function scanForAps(MikrotikDevice $device): array
    {
        $scannerResult = $this->runReadOnlyScanner($device);

        return $this->parser->parse($scannerResult);
    }

    private function runReadOnlyScanner(MikrotikDevice $device): array
    {
        $password = $device->getDecryptedPassword() ?? '';
        $python = config('services.mikrotik.python_binary', 'python');
        $scriptPath = base_path('scanner/mikrotik_scanner.py');

        $process = new Process([
            $python,
            $scriptPath,
            '--host',
            $device->host,
            '--port',
            (string) $device->ssh_port,
            '--username',
            $device->username,
            '--password-stdin',
        ]);

        $process->setInput($password);
        $process->setTimeout(60);
        $process->run();

        $output = trim($process->getOutput());
        $errorOutput = trim($process->getErrorOutput());

        if (! $process->isSuccessful() && $output === '') {
            return [
                'success' => false,
                'error' => $this->safeScannerError($errorOutput ?: 'Python scanner failed without output.'),
                'stage' => 'laravel_process',
            ];
        }

        $decoded = json_decode($output, true);

        if (! is_array($decoded)) {
            return [
                'success' => false,
                'error' => 'Scanner returned invalid JSON.',
                'stage' => 'json_decode',
            ];
        }

        return $decoded;
    }

    private function safeScannerError(string $error): string
    {
        if ($error === '') {
            return 'MikroTik scanner failed without output.';
        }

        if (str_contains(strtolower($error), 'password')) {
            return 'MikroTik scanner authentication or connection failed.';
        }

        return $error;
    }
}
