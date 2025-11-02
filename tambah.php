<?php
include 'koneksi.php';
$tabel = $_GET['tabel'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tabel === 'produk') {
        $stmt = $conn->prepare("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['nama_produk'], $_POST['harga'], $_POST['stok']]);
    } elseif ($tabel === 'pegawai') {
        $stmt = $conn->prepare("INSERT INTO pegawai (nama, jabatan, gaji) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['nama'], $_POST['jabatan'], $_POST['gaji']]);
    } elseif ($tabel === 'pelanggan') {
        $stmt = $conn->prepare("INSERT INTO pelanggan (nama, email, no_hp) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['nama'], $_POST['email'], $_POST['no_hp']]);
    }
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data <?= ucfirst($tabel) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #ffe4ec;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 40px;
            width: 450px;
        }
        h2 {
            text-align: center;
            color: #e91e63;
            font-weight: 600;
            margin-bottom: 25px;
        }
        .form-control {
            border-radius: 10px;
            height: 50px;
            font-size: 16px;
        }
        .btn-pink {
            background-color: #e91e63;
            color: white;
            border-radius: 10px;
            font-weight: 500;
        }
        .btn-pink:hover {
            background-color: #d81b60;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #555;
        }
        a:hover {
            color: #e91e63;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Tambah Data <?= ucfirst($tabel) ?></h2>
    <form method="POST">
        <?php if ($tabel === 'produk'): ?>
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>
        <?php elseif ($tabel === 'pegawai'): ?>
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jabatan</label>
                <input type="text" name="jabatan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gaji</label>
                <input type="number" name="gaji" class="form-control" required>
            </div>
        <?php elseif ($tabel === 'pelanggan'): ?>
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" required>
            </div>
        <?php endif; ?>
        <button type="submit" class="btn btn-pink w-100 mt-3">Simpan</button>
    </form>
    <a href="index.php">⬅️ Kembali</a>
</div>

</body>
</html>
