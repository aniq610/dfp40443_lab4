<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken(): string
{
    $_SESSION['csrfToken'] ??= bin2hex(random_bytes(32));
    return $_SESSION['csrfToken'];
}

function isValidToken(string $token): bool
{
    return hash_equals(csrfToken(), $token);
}

function newCaptcha(): string
{
    $first = random_int(1, 9);
    $second = random_int(1, 9);
    $_SESSION['captchaAnswer'] = $first + $second;

    return "{$first} + {$second}";
}

function isCorrectCaptcha(string $answer): bool
{
    $correct = $_SESSION['captchaAnswer'] ?? null;
    unset($_SESSION['captchaAnswer']);

    return $correct !== null && $answer === (string) $correct;
}