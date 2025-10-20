<?php
include 'koneksi.php';

try {
    $produk = $conn->query("SELECT * FROM produk ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $pelanggan = $conn->query("SELECT * FROM pelanggan ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $pegawai = $conn->query("SELECT * FROM pegawai ORDER BY id_pegawai ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Gagal mengambil data: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Database</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #ffe6ef;
            margin: 0;
            padding: 20px;
        }
        h2 {
            color: #333;
            text-align: center;
            margin-top: 40px;
        }
        table {
            width: 70%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #e91e63;
            color: white;
        }
        tr:hover {
            background-color: #f9d5e5;
        }
    </style>
</head>
<body>

    <h2>📦 Daftar Produk</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
        <?php foreach ($produk as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
            <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($p['stok'] ?? 0) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>👩‍💼 Daftar Pegawai</h2>
    <table>
        <tr>
            <th>ID Pegawai</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Gaji</th>
        </tr>
        <?php foreach ($pegawai as $pg): ?>
        <tr>
            <td><?= $pg['id_pegawai'] ?></td>
            <td><?= htmlspecialchars($pg['nama']) ?></td>
            <td><?= htmlspecialchars($pg['jabatan']) ?></td>
            <td>Rp <?= number_format($pg['gaji'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>👥 Daftar Pelanggan</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
        </tr>
        <?php foreach ($pelanggan as $pl): ?>
        <tr>
            <td><?= $pl['id'] ?></td>
            <td><?= htmlspecialchars($pl['nama']) ?></td>
            <td><?= htmlspecialchars($pl['email']) ?></td>
            <td><?= htmlspecialchars($pl['no_hp']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
