
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AuditEnvironment extends Command
{
    protected $signature = 'env:audit
                            {--required=APP_KEY,APP_ENV,APP_URL : Comma-separated required environment variables}';

    protected $description = 'Audit required environment variables and production settings';

    public function handle(): int
    {
        $required = array_filter(
            array_map('trim', explode(',', $this->option('required')))
        );

        $environment = config('app.env', 'unknown');
        $hasIssues = false;
        $results = [];

        $this->info('Laravel Environment Audit');
        $this->newLine();

        $this->line("Environment: {$environment}");
        $this->newLine();

        foreach (array_unique($required) as $variable) {
            $value = $this->getEnvironmentValue($variable);

            $configured = $value !== null
                && (! is_string($value) || trim($value) !== '');

            $status = $configured ? 'Configured' : 'Missing or empty';

            if (! $configured) {
                $hasIssues = true;
            }

            $results[] = [$variable, $status];
        }

        $this->table(['Variable', 'Status'], $results);

        if ($environment === 'production') {
            $this->newLine();
            $this->info('Production Checks');

            $debugEnabled = (bool) config('app.debug', false);

            $this->table(
                ['Setting', 'Status'],
                [[
                    'APP_DEBUG',
                    $debugEnabled ? 'Warning: Enabled' : 'Passed',
                ]]
            );

            if ($debugEnabled) {
                $hasIssues = true;
            }
        }

        $this->newLine();

        if ($hasIssues) {
            $this->error('Environment audit completed with issues.');

            return self::FAILURE;
        }

        $this->info('Environment audit completed successfully.');

        return self::SUCCESS;
    }

    private function getEnvironmentValue(string $key): mixed
    {
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }

        if (array_key_exists($key, $_SERVER)) {
            return $_SERVER[$key];
        }

        $value = getenv($key);

        return $value === false ? null : $value;
    }
}
