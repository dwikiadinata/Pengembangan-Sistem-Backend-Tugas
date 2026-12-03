<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$produkId = 1;
$jumlahTambah = 2;

$_SESSION['cart'][$produkId] = ($_SESSION['cart'][$produkId] ?? 0) + $jumlahTambah;

$produkList = [
    1 => ['nama' => 'Buku PHP Dasar', 'harga' => 75000],
    2 => ['nama' => 'Mouse Wireless', 'harga' => 120000],
    3 => ['nama' => 'Keyboard Mechanical', 'harga' => 350000],
];

$cart = $_SESSION['cart'] ?? [];
$totalHarga = 0;


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
</head>
<body>
    <h2>Isi Keranjang Belanja</h2>

    <?php if (empty($cart)): ?>
        <p>Keranjang masih kosong.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID Produk</th>
                    <th>Nama Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $id => $jumlah): ?>
                    <?php
                    if (!isset($produkList[$id])) {
                        continue;
                    }
                    $jumlah = (int)$jumlah;
                    $harga = $produkList[$id]['harga'];
                    $subtotal = $harga * $jumlah;
                    $totalHarga += $subtotal;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($produkList[$id]['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>Rp<?= number_format($harga, 0, ',', '.') ?></td>
                        <td><?= $jumlah ?></td>
                        <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Total Harga: Rp<?= number_format($totalHarga, 0, ',', '.') ?></h3>
    <?php endif; ?>
</body>
</html>