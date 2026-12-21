# laravel-production-starter

Expose Laravel readiness checks with a stable JSON contract.

## Run and test

Use a clean checkout. CI runs the same commands.

```sh
composer install --no-interaction --no-plugins --no-scripts
php test.php
```

## Example

Use PHP 8.3 and Composer. Load src.php in a Laravel application and register `Route::get("/ready", fn () => readiness(fn () => DB::select("select 1") !== []));` with the Route and DB facades. A passing probe returns HTTP 200 and a failed dependency returns HTTP 503.

## Limitations

This is a Laravel HTTP component. Supply a bounded probe with a short timeout and keep the route internal. Report exceptions separately through a redacting logger.

[Contribute](CONTRIBUTING.md) · [Security](SECURITY.md) · [MIT](LICENSE)
