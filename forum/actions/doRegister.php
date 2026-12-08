<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = 'Invalid request.';
    header('Location: ../register.php');
    exit();
}

$username         = trim($_POST['username'] ?? '');
$email            = trim($_POST['email'] ?? '');
$password         = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm-password'] ?? '';

if ($username === '') {
    $_SESSION['error_message'] = 'Username must be filled.';
    header('Location: ../register.php');
    exit();
}

if (strlen($username) > 50) {
    $_SESSION['error_message'] = 'Username must not exceed 50 characters.';
    header('Location: ../register.php');
    exit();
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_message'] = 'Invalid email format.';
    header('Location: ../register.php');
    exit();
}

$has_upper   = preg_match('/[A-Z]/', $password);
$has_lower   = preg_match('/[a-z]/', $password);
$has_number  = preg_match('/[0-9]/', $password);
$pass_length = strlen($password) >= 8;

if ($password === '' || !$pass_length || !$has_upper || !$has_lower || !$has_number) {
    $_SESSION['error_message'] = 'Password must be at least 8 characters long and include uppercase, lowercase, and numbers.';
    header('Location: ../register.php');
    exit();
}

if ($password !== $confirm_password) {
    $_SESSION['error_message'] = 'Passwords do not match.';
    header('Location: ../register.php');
    exit();
}

try {
    $check = $pdo->prepare('SELECT `id`, `username`, `email` FROM `users` WHERE `username` = ? OR `email` = ? LIMIT 1');
    $check->execute([$username, $email]);
    $existing = $check->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        if (strcasecmp($existing['username'], $username) === 0) {
            $_SESSION['error_message'] = 'Username is already taken.';
        } else {
            $_SESSION['error_message'] = 'Email is already registered.';
        }
        header('Location: ../register.php');
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $insert = $pdo->prepare('INSERT INTO `users` (`username`, `email`, `password_hash`) VALUES (?, ?, ?)');
    $insert->execute([$username, $email, $hashed_password]);

    $_SESSION['success_message'] = 'Registration successful. Please login.';
    header('Location: ../login.php');
    exit();
} catch (PDOException $e) {
    error_log('Register failed: ' . $e->getMessage());
    $_SESSION['error_message'] = 'Database error.';
    header('Location: ../register.php');
    exit();
}
