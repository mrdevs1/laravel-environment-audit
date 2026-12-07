
# Laravel Environment Audit

A practical Laravel Artisan command for checking required environment variables and identifying common environment configuration problems.

## Features

- Check required environment variables.
- Detect missing environment variables.
- Detect empty environment values.
- Use a customizable list of required variables.
- Identify debug mode enabled in production.
- Avoid displaying environment variable values or secrets.
- Return a failure exit code when configuration issues are detected.

## Requirements

- PHP 8.2 or later
- Laravel 11, 12, or 13

## Installation

Copy the command file into:

`app/Console/Commands/AuditEnvironment.php`

Laravel automatically discovers commands inside the `app/Console/Commands` directory.

No additional package is required.

## Usage

### Run the default environment audit

```bash
php artisan env:audit
```

The default required variables are:

- APP_KEY
- APP_ENV
- APP_URL

### Check additional required variables

```bash
php artisan env:audit --required=APP_KEY,APP_ENV,APP_URL,DB_HOST,DB_DATABASE
```

### Check production configuration

When the application environment is production, the command also checks whether debug mode is enabled.

## Example Output

```text
Laravel Environment Audit

Environment: production

Variable       Status
APP_KEY        Configured
APP_ENV        Configured
APP_URL        Configured

Production Checks
APP_DEBUG      Passed

Environment audit completed successfully.
```

If a required variable is missing or empty, the command reports the issue without printing its value.

## Exit Codes

- `0`: No detected issues.
- `1`: One or more configuration issues were detected.

## Important Notes

- The command checks the environment values available to the running PHP process.
- It does not print passwords, tokens, or secret values.
- It does not modify `.env` or `.env.example`.
- When Laravel configuration is cached, the `.env` file is not loaded during Artisan commands. The audit therefore checks values available to the running process, not the contents of an unloaded `.env` file.
- Keep `.env` out of source control. Use `.env.example` to document required configuration keys.

## Testing

Run the feature tests:

```bash
php artisan test --filter=EnvironmentAuditTest
```

## Project Structure

```text
app/
└── Console/
    └── Commands/
        └── AuditEnvironment.php

tests/
└── Feature/
    └── EnvironmentAuditTest.php
```

## References

- [Laravel Configuration Documentation](https://laravel.com/docs/13.x/configuration)
- [Laravel Artisan Documentation](https://laravel.com/docs/13.x/artisan)

## License

MIT
