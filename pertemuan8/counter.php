<?php
session_start();

if (isset($_POST['reset'])) {
    unset($_SESSION['kunjungan']);
    header("Location: counter.php");
    exit();
}

$_SESSION['kunjungan'] = ($_SESSION['kunjungan'] ?? 0) + 1;
?>
<!DOCTYPE html>
<html>
<body>
    <h3>Anda mengunjungi halaman ini <?= $_SESSION['kunjungan'] ?> kali.</h3>
    <form method="post">
        <button type="submit" name="reset">Reset Counter</button>
    </form>
</body>
</html>