<?php
$buku = [
    [
        "judul" => "Laskar Pelangi",
        "penulis" => "Andrea Hirata",
        "tahun" => 2005,
        "tersedia" => true
    ],
    [
        "judul" => "Seporsi Mie Ayam",
        "penulis" => "Budi Setiawan",
        "tahun" => 2026,
        "tersedia" => false
    ]
];

$data = json_encode($buku);
echo $data;

$data = json_decode($data, true);
echo "<br>";

foreach ($data as $itemBuku) {
    echo $itemBuku["judul"] . "<br>";
}