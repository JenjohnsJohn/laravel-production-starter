<?php
declare(strict_types=1);

use Illuminate\Http\JsonResponse;

function readiness(callable $probe): JsonResponse
{
    try {
        $ready = $probe() === true;
    } catch (Throwable $failure) {
        $ready = false;
    }
    return new JsonResponse(['ready' => $ready], $ready ? 200 : 503,
        ['Cache-Control' => 'no-store']);
}
