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

        if (! filled($python)) {
            return $this->diagnosticFailure(
                'python_binary_invalid',
                'Python binary invalid.',
                'Set PYTHON_BINARY to a working Python executable.'
            );
        }

        if (! is_file($scriptPath)) {
            return $this->diagnosticFailure(
                'scanner_script_missing',
                'Scanner script missing.',
                'Confirm scanner/mikrotik_scanner.py exists on the server.'
            );
        }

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

        try {
            $process->run();
        } catch (\Throwable $exception) {
            return $this->diagnosticFailure(
                'python_binary_invalid',
                'Python binary invalid.',
                'The configured Python binary could not be started.'
            );
        }

        $output = trim($process->getOutput());
        $errorOutput = trim($process->getErrorOutput());

        if (! $process->isSuccessful() && $output === '') {
            return $this->diagnosticFromError($errorOutput ?: 'Python scanner failed without output.', 'laravel_process');
        }

        $decoded = json_decode($output, true);

        if (! is_array($decoded)) {
            return $this->diagnosticFailure(
                'invalid_json',
                'Invalid scanner JSON output.',
                'The scanner process ran, but Laravel could not parse its JSON response.',
                'json_decode',
                $output
            );
        }

        if (! ($decoded['success'] ?? false)) {
            return array_merge($decoded, $this->diagnosticFromError(
                (string) ($decoded['error'] ?? 'Real MikroTik scanner failed.'),
                (string) ($decoded['stage'] ?? 'scanner')
            ));
        }

        return array_merge($decoded, [
            'error_code' => null,
            'safe_message' => null,
            'technical_hint' => null,
        ]);
    }

    private function diagnosticFromError(string $error, string $stage): array
    {
        $safeError = $this->redactSensitiveText($error);
        $lower = strtolower($safeError);

        if ($safeError === '') {
            return $this->diagnosticFailure(
                'scanner_no_output',
                'Scanner failed without output.',
                'Check Python, Paramiko, and server permissions.',
                $stage
            );
        }

        if (
            $stage === 'laravel_process'
            && (
                str_contains($lower, 'not recognized')
                || str_contains($lower, 'no such file')
                || str_contains($lower, 'cannot find')
                || str_contains($lower, 'not found')
                || str_contains($lower, 'unable to launch')
            )
        ) {
            return $this->diagnosticFailure(
                'python_binary_invalid',
                'Python binary invalid.',
                'The configured Python binary could not be started.',
                $stage,
                $safeError
            );
        }

        if (str_contains($lower, 'paramiko is not installed') || str_contains($lower, 'no module named') && str_contains($lower, 'paramiko')) {
            return $this->diagnosticFailure(
                'paramiko_missing',
                'Paramiko missing.',
                'Install Paramiko for the configured Python: python -m pip install paramiko.',
                $stage,
                $safeError
            );
        }

        if (str_contains($lower, 'authentication failed')) {
            return $this->diagnosticFailure(
                'ssh_auth_failed',
                'SSH authentication failed.',
                'Check the MikroTik username/password and confirm the user can log in with read-only permissions.',
                $stage,
                $safeError
            );
        }

        if (str_contains($lower, 'timed out') || str_contains($lower, 'timeout')) {
            return $this->diagnosticFailure(
                'ssh_timeout',
                'SSH timeout.',
                'Check host reachability, SSH port, VPN/routing, and Windows firewall rules.',
                $stage,
                $safeError
            );
        }

        if (str_contains($lower, 'connection refused')) {
            return $this->diagnosticFailure(
                'cannot_reach_host',
                'Cannot reach host.',
                'The host responded but refused SSH. Check SSH service and port.',
                $stage,
                $safeError
            );
        }

        if (str_contains($lower, 'kex') || str_contains($lower, 'key exchange') || str_contains($lower, 'negotiation')) {
            return $this->diagnosticFailure(
                'ssh_negotiation_failed',
                'SSH negotiation failed.',
                'RouterOS and Paramiko could not agree on SSH algorithms. Check RouterOS version and Paramiko version.',
                $stage,
                $safeError
            );
        }

        if (str_contains($lower, 'password')) {
            return $this->diagnosticFailure(
                'ssh_auth_or_connection_failed',
                'MikroTik scanner authentication or connection failed.',
                'Check read-only credentials and network reachability.',
                $stage
            );
        }

        return $this->diagnosticFailure(
            'scanner_failed',
            'MikroTik scanner failed.',
            $safeError,
            $stage,
            $safeError
        );
    }

    private function diagnosticFailure(
        string $errorCode,
        string $safeMessage,
        string $technicalHint,
        string $stage = 'scanner',
        ?string $rawOutput = null
    ): array {
        return [
            'success' => false,
            'error' => $safeMessage,
            'error_code' => $errorCode,
            'safe_message' => $safeMessage,
            'technical_hint' => $this->redactSensitiveText($technicalHint),
            'raw_output' => $rawOutput ? $this->redactSensitiveText($rawOutput) : null,
            'stage' => $stage,
        ];
    }

    private function redactSensitiveText(string $text): string
    {
        $text = preg_replace('/password[=:]\S+/i', 'password=[redacted]', $text) ?? $text;
        $text = preg_replace('/--password(?:-stdin)?\s+\S+/i', '--password [redacted]', $text) ?? $text;

        return trim($text);
    }
}
