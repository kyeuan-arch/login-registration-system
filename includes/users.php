<?php
/**
 * Very small user store backed by a JSON file (no database setup needed).
 * Passwords are never stored in plain text — only password_hash() output.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function load_users(): array
{
    if (!file_exists(USERS_FILE)) {
        return [];
    }
    $data = json_decode((string) file_get_contents(USERS_FILE), true);
    return is_array($data) ? $data : [];
}

function save_users(array $users): bool
{
    $dir = dirname(USERS_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $json = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    return file_put_contents(USERS_FILE, $json, LOCK_EX) !== false;
}

function find_user(string $email): ?array
{
    $users = load_users();
    return $users[strtolower($email)] ?? null;
}

function username_taken(string $username): bool
{
    foreach (load_users() as $user) {
        if (strcasecmp($user['username'] ?? '', $username) === 0) {
            return true;
        }
    }
    return false;
}

function create_user(string $email, string $username, string $password): bool
{
    $users = load_users();
    $key = strtolower($email);
    $users[$key] = [
        'email'      => $key,
        'username'   => $username,
        'password'   => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s'),
    ];
    return save_users($users);
}
