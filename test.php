<?php
declare(strict_types=1);
require __DIR__.'/vendor/autoload.php';
require __DIR__.'/src.php';

function check(bool $valid): void {
    if (!$valid) throw new RuntimeException('check failed');
}

foreach ([1, 2] as $attempt) {
    $ok = readiness(fn () => true);
    check($ok->getStatusCode() === 200 && $ok->getData(true) === ['ready'=>true]);
    check(readiness(fn () => 'true')->getStatusCode() === 503);
    $failure = readiness(fn () => throw new RuntimeException('internal'));
    check($failure->getStatusCode() === 503);
    check($failure->getData(true) === ['ready'=>false]);
    check(!str_contains($failure->getContent(), 'internal'));
}
echo "Checks passed\n";
