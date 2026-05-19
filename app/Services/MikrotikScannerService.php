<?php

namespace App\Services;

use App\Models\MikrotikDevice;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\Process\Process;

class MikrotikScannerService
{
    public function testConnection(MikrotikDevice $device): array
    {
        // The MikrotikDevice model uses the 'encrypted' cast which exposes the
        // decrypted password when accessing the attribute, so we can use it
        // directly here.
        $password = $device->encrypted_password ?? '';

        $python = env('PYTHON_BINARY', 'python');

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
            '--password',
            $password,
        ]);

        $process->setTimeout(60);
        $process->run();

        $output = trim($process->getOutput());
        $errorOutput = trim($process->getErrorOutput());

        if (! $process->isSuccessful() && $output === '') {
            return [
                'success' => false,
                'error' => $errorOutput ?: 'Python scanner failed without output.',
                'stage' => 'laravel_process',
            ];
        }

        $decoded = json_decode($output, true);

        if (! is_array($decoded)) {
            return [
                'success' => false,
                'error' => 'Scanner returned invalid JSON.',
                'stage' => 'json_decode',
                'raw_output' => $output,
                'error_output' => $errorOutput,
            ];
        }

        return $decoded;
    }
}
