<?php

declare(strict_types=1);

function createUser(string $name, string $email, string $password, string $role): void
{
    $statement = db()->prepare(
        'INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :password_hash, :role)'
    );

    $statement->execute([
        'name' => $name,
        'email' => strtolower($email),
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
    ]);
}

function findUserByEmail(string $email): ?array
{
    $statement = db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $statement->execute(['email' => strtolower($email)]);
    $user = $statement->fetch();

    return $user ?: null;
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

function isOrganizer(): bool
{
    return isLoggedIn() && currentUser()['role'] === 'organizer';
}

function isParticipant(): bool
{
    return isLoggedIn() && currentUser()['role'] === 'participant';
}

function loginUser(array $user): void
{
    session_regenerate_id(true);
    unset($user['password_hash']);
    $_SESSION['user'] = $user;
}

function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }

    session_destroy();
    session_start();
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        flash('error', 'Please sign in to continue.');
        redirectTo('index.php?page=login');
    }
}

function requireOrganizer(): void
{
    requireLogin();

    if (!isOrganizer()) {
        abortIf(true, 403, 'This area is available to organizers only.');
    }
}

function requireParticipant(): void
{
    requireLogin();

    if (!isParticipant()) {
        abortIf(true, 403, 'This area is available to participants only.');
    }
}
