<?php

session_start();
require_once __DIR__ . '/db.php';

function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

function login(string $username, string $password): bool
{
    global $pdo;

    if (!$pdo) {
        // No DB connection, fail authentication
        return false;
    }

    $stmt = $pdo->prepare('SELECT username, password_hash FROM users WHERE username = :username LIMIT 1');
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if (!$user) {
        return false;
    }

    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }

    $_SESSION['user'] = $user['username'];

    return true;
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

