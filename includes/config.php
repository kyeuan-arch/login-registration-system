<?php
/**
 * Shared setup: session, storage path and small helper functions.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const USERS_FILE = __DIR__ . '/../data/users.json';

/** Escape output for safe HTML display (prevents XSS). */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Trim input and strip invisible control characters. */
function clean(string $key): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    return trim(preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? '');
}

/** Store a one-time message shown on the next page load. */
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Read and clear the one-time message. */
function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/** CSRF token so forms can only be submitted from this site. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid(): bool
{
    $token = $_POST['csrf'] ?? '';
    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
}

function redirect(string $page): never
{
    header('Location: ' . $page);
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}
