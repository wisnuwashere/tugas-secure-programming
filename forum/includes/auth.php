<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/function.php';

function clear_remember_me_cookie(): void
{
    if (isset($_COOKIE['remember_me'])) {
        setcookie('remember_me', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE['remember_me']);
    }
}

function check_remember_me(PDO $pdo): void
{
    if (isset($_SESSION['user_id']) || empty($_COOKIE['remember_me'])) {
        return;
    }

    $hashed_token = hash('sha256', $_COOKIE['remember_me']);

    try {
        $stmt = $pdo->prepare('SELECT `id`, `username`, `email` FROM `users` WHERE `remember_token` = ? LIMIT 1');
        $stmt->execute([$hashed_token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['authentication'] = true;
            $_SESSION['user_id']        = (int) $user['id'];
            $_SESSION['username']       = $user['username'];
            $_SESSION['email']          = $user['email'];
        } else {
            clear_remember_me_cookie();
        }
    } catch (PDOException $e) {
        error_log('Remember me check failed: ' . $e->getMessage());
    }
}

function current_user(PDO $pdo): ?array
{
    check_remember_me($pdo);

    if (empty($_SESSION['user_id'])) {
        return null;
    }

    try {
        $stmt = $pdo->prepare('SELECT `id`, `username`, `email`, `avatar`, `bio`, `created_at` FROM `users` WHERE `id` = ? LIMIT 1');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $_SESSION = [];
            return null;
        }

        return $user;
    } catch (PDOException $e) {
        error_log('Current user fetch failed: ' . $e->getMessage());
        return null;
    }
}

function require_login(PDO $pdo, string $redirect_to = 'login.php'): array
{
    $user = current_user($pdo);
    if ($user === null) {
        header('Location: ' . $redirect_to);
        exit();
    }

    return $user;
}

function redirect_if_logged_in(PDO $pdo, string $redirect_to = 'index.php'): void
{
    if (current_user($pdo) !== null) {
        header('Location: ' . $redirect_to);
        exit();
    }
}
