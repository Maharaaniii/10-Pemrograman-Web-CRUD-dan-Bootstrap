<?php
include 'koneksi.php';

// Ambil data produk dari database
try {
    $stmt = $conn->query("SELECT * FROM produk ORDER BY id ASC");
    $produk = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Gagal mengambil data produk: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style.css">
  <title>Katalog Produk</title>
</head>
<body style="background-color:#ffe6ef;">

<section id="proyek" class="projects">
  <h2 style="text-align:center; color:#333;">Katalog Produk</h2>
  <div class="project-container" style="display:flex; justify-content:center; gap:30px; flex-wrap:wrap;">

  <?php if (!empty($produk)): ?>
    <?php foreach ($produk as $p): ?>
      <div class="project-card" style="background:#fff; padding:20px; border-radius:15px; box-shadow:0 2px 10px rgba(0,0,0,0.1); width:250px; text-align:center;">
        <h3><?= htmlspecialchars($p['nama_produk']) ?></h3>
        <p class="harga" style="color:#e91e63; font-weight:bold;">Rp.<?= number_format($p['harga'], 0, ',', '.') ?></p>
        <p><?= !empty($p['deskripsi']) ? htmlspecialchars($p['deskripsi']) : '-' ?></p>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p style="text-align:center;">Tidak ada produk yang tersedia saat ini.</p>
  <?php endif; ?>

  </div>
</section>

</body>
</html>
