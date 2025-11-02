<?php
include 'koneksi.php';

$produk = $conn->query("SELECT * FROM produk ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
$pegawai = $conn->query("SELECT * FROM pegawai ORDER BY id_pegawai ASC")->fetchAll(PDO::FETCH_ASSOC);
$pelanggan = $conn->query("SELECT * FROM pelanggan ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

include 'bootstrap.php';
?>
