<?php
session_start();
    $name = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    
    if (empty($name) || empty($pass)) {
    $_SESSION['Login_error'] = "All fields are required.";
    header("Location: ../login.php");
    exit;
}
require_once __DIR__ . '/../config/db.php';
    try {
    $check_query = "SELECT `name`, `password_hash` FROM `users` WHERE `name` = ? LIMIT 1";
    $userCheck = $pdo->prepare($check_query);
    $userCheck->execute([$name]);
    
    $user = $userCheck ->fetch(PDO::FETCH_ASSOC);
    if($user && password_verify($pass, $user['password_hash'])){
        session_regenerate_id(TRUE);
        $_SESSION['authentication'] = TRUE;
        $_SESSION['name'] = $user['name'];
        header("Location: ../index.php");
        exit;
    } else {
        $_SESSION['Login_error'] = "invalid user or pass";
        header("Location: ../login.php");
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['Login_error'] = "Database error";
    header("Location: ../login.php");
    exit;
}
?>