<?php
require_once 'config.php';

function authenticateUser($email, $password)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        return $user;
    }

    return false;
}

function logout()
{
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>