<?php
require_once __DIR__ . '/../includes/auth.php';

if (!empty($_SESSION['user_id'])) {
    try {
        $clear = $pdo->prepare('UPDATE `users` SET `remember_token` = NULL WHERE `id` = ?');
        $clear->execute([$_SESSION['user_id']]);
    } catch (PDOException $e) {
        error_log('Logout token clear failed: ' . $e->getMessage());
    }
}

clear_remember_me_cookie();

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        [
            'expires'  => time() - 42000,
            'path'     => $params['path'],
            'domain'   => $params['domain'],
            'secure'   => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]
    );
}

session_destroy();

session_start();
session_regenerate_id(true);

$is_direct = isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__);
$target    = $is_direct ? '../login.php' : 'login.php';
header('Location: ' . $target);
exit();
