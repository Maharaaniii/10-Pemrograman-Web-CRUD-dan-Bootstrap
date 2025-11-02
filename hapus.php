<?php
include 'koneksi.php';
$tabel = $_GET['tabel'];
$id = $_GET['id'];

if ($tabel === 'produk') {
    $conn->query("DELETE FROM produk WHERE id=$id");
} elseif ($tabel === 'pegawai') {
    $conn->query("DELETE FROM pegawai WHERE id_pegawai=$id");
} else {
    $conn->query("DELETE FROM pelanggan WHERE id=$id");
}

header("Location: index.php");
exit;
?>
