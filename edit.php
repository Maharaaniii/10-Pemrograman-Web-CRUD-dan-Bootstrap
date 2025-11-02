<?php
include 'koneksi.php';
$tabel = $_GET['tabel'];
$id = $_GET['id'];

if ($tabel === 'produk') {
    $data = $conn->query("SELECT * FROM produk WHERE id=$id")->fetch(PDO::FETCH_ASSOC);
} elseif ($tabel === 'pegawai') {
    $data = $conn->query("SELECT * FROM pegawai WHERE id_pegawai=$id")->fetch(PDO::FETCH_ASSOC);
} else {
    $data = $conn->query("SELECT * FROM pelanggan WHERE id=$id")->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($tabel === 'produk') {
        $stmt = $conn->prepare("UPDATE produk SET nama_produk=?, harga=?, stok=? WHERE id=?");
        $stmt->execute([$_POST['nama_produk'], $_POST['harga'], $_POST['stok'], $id]);
    } elseif ($tabel === 'pegawai') {
        $stmt = $conn->prepare("UPDATE pegawai SET nama=?, jabatan=?, gaji=? WHERE id_pegawai=?");
        $stmt->execute([$_POST['nama'], $_POST['jabatan'], $_POST['gaji'], $id]);
    } else {
        $stmt = $conn->prepare("UPDATE pelanggan SET nama=?, email=?, no_hp=? WHERE id=?");
        $stmt->execute([$_POST['nama'], $_POST['email'], $_POST['no_hp'], $id]);
    }
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Data</title></head>
<body style="font-family:Segoe UI; background:#fff0f5; padding:30px;">
<h2>Edit Data <?= ucfirst($tabel) ?></h2>
<form method="POST">
<?php if ($tabel === 'produk'): ?>
    Nama Produk: <input name="nama_produk" value="<?= $data['nama_produk'] ?>"><br><br>
    Harga: <input type="number" name="harga" value="<?= $data['harga'] ?>"><br><br>
    Stok: <input type="number" name="stok" value="<?= $data['stok'] ?>"><br><br>
<?php elseif ($tabel === 'pegawai'): ?>
    Nama: <input name="nama" value="<?= $data['nama'] ?>"><br><br>
    Jabatan: <input name="jabatan" value="<?= $data['jabatan'] ?>"><br><br>
    Gaji: <input type="number" name="gaji" value="<?= $data['gaji'] ?>"><br><br>
<?php else: ?>
    Nama: <input name="nama" value="<?= $data['nama'] ?>"><br><br>
    Email: <input name="email" value="<?= $data['email'] ?>"><br><br>
    No HP: <input name="no_hp" value="<?= $data['no_hp'] ?>"><br><br>
<?php endif; ?>
    <button type="submit">Update</button>
</form>
<br><a href="index.php">⬅️ Kembali</a>
</body>
</html>
