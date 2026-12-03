<?php
require 'auth.php';
wajibRole(['admin', 'editor']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Editor</title>
</head>
<body>
    <h1>Halaman Editor</h1>
    <h1>Halo <?= htmlspecialchars($_SESSION['user']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</h1>
    <a href="logout.php">Logout</a>
</body>
</html>