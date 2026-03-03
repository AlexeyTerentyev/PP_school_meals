<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/**
 * Пытается авторизовать пользователя.
 */
function attemptLogin(string $username, string $password): bool
{
    $sql = 'SELECT u.id, u.username, u.password_hash, r.name AS role_name
            FROM users u
            INNER JOIN roles r ON r.id = u.role_id
            WHERE u.username = :username
            LIMIT 1';

    $stmt = db()->prepare($sql);
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, (string) $user['password_hash'])) {
        return false;
    }

    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'username' => (string) $user['username'],
        'role' => (string) $user['role_name'],
    ];

    return true;
}

/**
 * Возвращает текущего пользователя или null.
 */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Проверка доступа по ролям.
 *
 * @param string[] $allowedRoles
 */
function requireRole(array $allowedRoles): void
{
    requireLogin();

    $user = currentUser();
    $role = $user['role'] ?? '';

    if (!in_array($role, $allowedRoles, true)) {
        http_response_code(403);
        echo 'Доступ запрещен.';
        exit;
    }
}

function isAdmin(): bool
{
    $user = currentUser();
    return ($user['role'] ?? '') === 'admin';
}

function isOperator(): bool
{
    $user = currentUser();
    return ($user['role'] ?? '') === 'operator';
}

function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}
