<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['Login_error'] = 'Invalid request.';
    header('Location: ../login.php');
    exit();
}

$username    = trim($_POST['username'] ?? '');
$pass        = $_POST['password'] ?? '';
$remember_me = isset($_POST['remember_me']);

if ($username === '' || $pass === '') {
    $_SESSION['Login_error'] = 'All fields are required.';
    header('Location: ../login.php');
    exit();
}

$usernameError = validate_username($username, 1, 50);
if ($usernameError !== null) {
    $_SESSION['Login_error'] = $usernameError;
    header('Location: ../login.php');
    exit();
}

try {
    $check_query = 'SELECT `id`, `username`, `email`, `password_hash` FROM `users` WHERE `username` = ? LIMIT 1';
    $userCheck   = $pdo->prepare($check_query);
    $userCheck->execute([$username]);

    $user = $userCheck->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['authentication'] = true;
        $_SESSION['user_id']        = (int) $user['id'];
        $_SESSION['username']       = $user['username'];
        $_SESSION['email']          = $user['email'];

        if ($remember_me) {
            $token        = bin2hex(random_bytes(32));
            $hashed_token = hash('sha256', $token);

            $update = $pdo->prepare('UPDATE `users` SET `remember_token` = ? WHERE `id` = ?');
            $update->execute([$hashed_token, $user['id']]);

            setcookie('remember_me', $token, [
                'expires'  => time() + (7 * 24 * 60 * 60),
                'path'     => '/',
                'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } else {
            clear_remember_me_cookie();
        }

        header('Location: ../index.php');
        exit();
    } else {
        $_SESSION['Login_error'] = 'Invalid username or password.';
        header('Location: ../login.php');
        exit();
    }
} catch (PDOException $e) {
    error_log('Login failed: ' . $e->getMessage());
    $_SESSION['Login_error'] = 'Database error.';
    header('Location: ../login.php');
    exit();
}
