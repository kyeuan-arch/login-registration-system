<?php
/**
 * Server-side validation rules. Each function returns an error message,
 * or null when the value is valid.
 */

declare(strict_types=1);

function validate_username(string $username): ?string
{
    if ($username === '') {
        return 'Username is required.';
    }
    if (strlen($username) < 3 || strlen($username) > 20) {
        return 'Username must be 3 to 20 characters.';
    }
    if (!preg_match('/^[A-Za-z0-9_]+$/', $username)) {
        return 'Use only letters, numbers and underscores.';
    }
    return null;
}


function validate_email(string $email): ?string
{
    if ($email === '') {
        return 'Email address is required.';
    }
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address (e.g. name@example.com).';
    }
    return null;
}

/** Returns the list of password rules and whether each one passes. */
function password_rules(string $password): array
{
    return [
        'At least 8 characters'        => strlen($password) >= 8,
        'One uppercase letter'         => (bool) preg_match('/[A-Z]/', $password),
        'One lowercase letter'         => (bool) preg_match('/[a-z]/', $password),
        'One number'                   => (bool) preg_match('/\d/', $password),
        'One special character (!@#…)' => (bool) preg_match('/[^A-Za-z0-9]/', $password),
    ];
}

function validate_password(string $password): ?string
{
    if ($password === '') {
        return 'Password is required.';
    }
    $missing = array_keys(array_filter(password_rules($password), fn ($ok) => !$ok));
    if ($missing) {
        return 'Password needs: ' . strtolower(implode(', ', $missing)) . '.';
    }
    return null;
}

function validate_confirm(string $password, string $confirm): ?string
{
    if ($confirm === '') {
        return 'Please confirm your password.';
    }
    if (!hash_equals($password, $confirm)) {
        return 'Passwords do not match.';
    }
    return null;
}
