<?php

namespace App\Services;

use Symfony\Component\Process\Process;

class ScannerReadinessService
{
    public const ALLOWED_COMMANDS = [
        'resource' => '/system resource print',
        'interfaces' => '/interface print terse',
        'bridges' => '/interface bridge print terse',
        'bridge_ports' => '/interface bridge port print terse',
        'bridge_hosts' => '/interface bridge host print terse',
        'ip_addresses' => '/ip address print terse',
        'arp' => '/ip arp print terse',
        'dhcp_leases' => '/ip dhcp-server lease print terse',
        'identity' => '/system identity print',
    ];

    private const FORBIDDEN_PATHS = [
        '/ip hotspot',
        '/ppp',
        '/queue',
        '/ip firewall',
        '/ip pool',
        '/radius',
        '/system script',
        '/system scheduler',
        '/ip dhcp-server set',
    ];

    private const FORBIDDEN_OPERATIONS = ['add', 'set', 'remove', 'enable', 'disable'];

    public function scannerMode(): string
    {
        return config('services.mikrotik.scanner_mode', 'mock');
    }

    public function pythonBinary(): string
    {
        return config('services.mikrotik.python_binary', 'python');
    }

    public function scriptPath(): string
    {
        return base_path('scanner/mikrotik_scanner.py');
    }

    public function scriptExists(): bool
    {
        return is_file($this->scriptPath());
    }

    public function configuredCommands(): array
    {
        if (! $this->scriptExists()) {
            return [];
        }

        $source = (string) file_get_contents($this->scriptPath());

        if (! preg_match('/READ_ONLY_COMMANDS\s*=\s*\{(?P<body>.*?)\n\}/s', $source, $match)) {
            return [];
        }

        preg_match_all('/"([^"]+)"\s*:\s*"([^"]+)"/', $match['body'], $commands, PREG_SET_ORDER);

        return collect($commands)
            ->mapWithKeys(fn (array $command) => [$command[1] => $command[2]])
            ->all();
    }

    public function commandListMatchesAllowed(): bool
    {
        return $this->configuredCommands() === self::ALLOWED_COMMANDS;
    }

    public function forbiddenCommandFindings(): array
    {
        $findings = [];

        foreach ($this->configuredCommands() as $key => $command) {
            $lowerCommand = strtolower($command);

            foreach (self::FORBIDDEN_PATHS as $path) {
                if (str_contains($lowerCommand, $path)) {
                    $findings[] = $key . ': forbidden path ' . $path;
                }
            }

            foreach (self::FORBIDDEN_OPERATIONS as $operation) {
                if (preg_match('/(^|\s)' . preg_quote($operation, '/') . '(\s|$)/i', $command)) {
                    $findings[] = $key . ': forbidden operation ' . $operation;
                }
            }
        }

        return $findings;
    }

    public function pythonCheck(): array
    {
        return $this->runPythonCommand([$this->pythonBinary(), '--version']);
    }

    public function paramikoCheck(): array
    {
        return $this->runPythonCommand([$this->pythonBinary(), '-c', 'import paramiko; print("ok")']);
    }

    public function checks(): array
    {
        $python = $this->pythonCheck();
        $paramiko = $python['ok'] ? $this->paramikoCheck() : [
            'ok' => false,
            'message' => 'Skipped because Python did not execute successfully.',
        ];

        return [
            'scanner_mode' => $this->scannerMode(),
            'python_binary' => $this->pythonBinary(),
            'script_path' => $this->scriptPath(),
            'script_exists' => $this->scriptExists(),
            'python' => $python,
            'paramiko' => $paramiko,
            'commands' => $this->configuredCommands(),
            'allowed_commands' => self::ALLOWED_COMMANDS,
            'command_list_matches_allowed' => $this->commandListMatchesAllowed(),
            'forbidden_findings' => $this->forbiddenCommandFindings(),
        ];
    }

    private function runPythonCommand(array $command): array
    {
        try {
            $process = new Process($command);
            $process->setTimeout(8);
            $process->run();

            return [
                'ok' => $process->isSuccessful(),
                'message' => trim($process->getOutput() ?: $process->getErrorOutput()) ?: 'No output.',
            ];
        } catch (\Throwable $exception) {
            return [
                'ok' => false,
                'message' => 'Unable to run configured Python binary.',
            ];
        }
    }
}
