
<?php

namespace Tests\Feature;

use Tests\TestCase;

class EnvironmentAuditTest extends TestCase
{
    protected array $originalEnv;

    protected array $originalServer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalEnv = $_ENV;
        $this->originalServer = $_SERVER;
    }

    protected function tearDown(): void
    {
        $_ENV = $this->originalEnv;
        $_SERVER = $this->originalServer;

        parent::tearDown();
    }

    private function configureRequiredVariables(): void
    {
        $_ENV['APP_KEY'] = 'test-key';
        $_ENV['APP_ENV'] = 'testing';
        $_ENV['APP_URL'] = 'http://localhost';

        config([
            'app.env' => 'testing',
            'app.debug' => false,
        ]);
    }

    public function test_it_passes_when_required_variables_are_configured(): void
    {
        $this->configureRequiredVariables();

        $this->artisan('env:audit')
            ->expectsOutput('Laravel Environment Audit')
            ->expectsOutput('Environment: testing')
            ->assertSuccessful();
    }

    public function test_it_detects_missing_required_variables(): void
    {
        unset($_ENV['AUDIT_TEST_REQUIRED']);

        $this->artisan('env:audit', [
            '--required' => 'AUDIT_TEST_REQUIRED',
        ])
            ->expectsOutput('Environment audit completed with issues.')
            ->assertFailed();
    }

    public function test_it_detects_empty_environment_variables(): void
    {
        $_ENV['AUDIT_TEST_EMPTY'] = '   ';

        $this->artisan('env:audit', [
            '--required' => 'AUDIT_TEST_EMPTY',
        ])
            ->expectsOutput('Environment audit completed with issues.')
            ->assertFailed();
    }

    public function test_it_detects_debug_mode_enabled_in_production(): void
    {
        $this->configureRequiredVariables();

        config([
            'app.env' => 'production',
            'app.debug' => true,
        ]);

        $this->artisan('env:audit')
            ->expectsOutput('Production Checks')
            ->expectsOutput('Environment audit completed with issues.')
            ->assertFailed();
    }
}
