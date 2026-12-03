<?php

session_start();

$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';

$users = [
    'admin'  => ['pass' => '123', 'role' => 'admin'],
    'editor' => ['pass' => '123', 'role' => 'editor'],
    'viewer' => ['pass' => '123', 'role' => 'viewer'],
];

if (isset($users[$user]) && $pass === $users[$user]['pass']) {
    $_SESSION['login'] = true;
    $_SESSION['user']  = $user;
    $_SESSION['role']  = $users[$user]['role'];
    
    if($_SESSION['role'] === 'admin') {
        header("Location: admin.php");
    } elseif ($_SESSION['role'] === 'editor') {
        header("Location: editor.php");
    } else {
        header("Location: beranda.php");
    }
    exit();
} else {
    $_SESSION['flash'] = "Username atau password salah!";
    header("Location: login.php");
    exit();
}
?>


