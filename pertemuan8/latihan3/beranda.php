<?php
require 'auth.php';
wajibRole(['admin', 'editor', 'viewer']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda</title>
</head>
<body>
    <h1>Halaman Beranda</h1>
    <h1>Halo <?= htmlspecialchars($_SESSION['user']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</h1>
    <a href="logout.php">Logout</a>
</body>
</html>