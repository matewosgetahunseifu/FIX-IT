<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function abort(int $code, string $message): void
{
    http_response_code($code);
    require BASE_PATH . '/app/views/errors/error.php';
}
