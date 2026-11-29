<?php
session_start();

function wajibLogin() {
    if (empty($_SESSION['login'])) {
        header("Location: login.php");
        exit();
    }
}

function wajibRole(array $roles) {
    wajibLogin();
    if (!in_array($_SESSION['role'], $roles)) {
        http_response_code(403);
        exit("Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.");
    }
}

// function cekTimeout($batasDetik = 10) {
//     if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $batasDetik) {
//         session_unset();
//         session_destroy();
//         header("Location: login.php?expired=1");
//         exit();
//     }
//     $_SESSION['last_activity'] = time();
// }