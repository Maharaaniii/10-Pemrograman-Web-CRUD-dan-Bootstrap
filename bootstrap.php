<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
    body { 
        font-family: 'Poppins', sans-serif;
        background-color: #ffe6ef;
        color: #333;
        margin: 0;
        padding: 0;
    }

    /* Navbar */
    nav.navbar {
        background-color: #e91e63 !important;
    }
    .navbar-brand, .nav-link {
        color: white !important;
    }
    .nav-link:hover {
        color: #ffccda !important;
    }

    /* Tombol custom pink */
    .btn-custom {
        background-color: #e91e63;
        color: white !important;
        border-radius: 8px;
        padding: 8px 14px;
        text-decoration: none;
        transition: background 0.3s;
    }
    .btn-custom:hover {
        background-color: #c2185b;
    }

    /* Tabel */
    table.table {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        background-color: white;
    }

    table.table thead th {
        background-color: #e91e63 !important;
        color: white !important;
        text-align: center;
        vertical-align: middle;
    }

    table.table tbody tr {
        background-color: #ffe6ef !important;
        transition: background-color 0.3s ease;
    }

    table.table tbody tr:hover {
        background-color: #f8bbd0 !important;
    }

    table.table td {
        vertical-align: middle;
        text-align: center;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-top: 40px;
        font-weight: 600;
    }

    .add {
        display: block;
        text-align: center;
        margin: 20px;
    }

    /* === Styling Form Tambah/Edit Data === */
    .form-container {
        max-width: 600px;
        margin: 60px auto;
        background: white;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .form-container h3 {
        text-align: center;
        color: #e91e63;
        margin-bottom: 25px;
        font-weight: 600;
    }

    .form-label {
        font-weight: 500;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px;
        border: 1px solid #ccc;
    }

    .btn-submit {
        width: 100%;
        background-color: #e91e63;
        border: none;
        color: white;
        padding: 10px;
        border-radius: 8px;
        font-weight: 500;
        transition: background-color 0.3s;
    }

    .btn-submit:hover {
        background-color: #c2185b;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #e91e63;
        text-decoration: none;
    }
    .back-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🌸 CRUD System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tambah.php?tabel=produk">Tambah Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tambah.php?tabel=pegawai">Tambah Pegawai</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tambah.php?tabel=pelanggan">Tambah Pelanggan</a>
        </li>
      </ul>
    </div>
  </div>
</nav>


<div class="container mt-4">

    <h2>📦 Data Produk</h2>
    <div class="add"><a href="tambah.php?tabel=produk" class="btn-custom">➕ Tambah Produk</a></div>
    <table class="table table-striped">
        <thead>
            <tr><th>ID</th><th>Nama Produk</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($produk as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
            <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
            <td><?= $p['stok'] ?></td>
            <td>
                <a href="edit.php?tabel=produk&id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                <a href="hapus.php?tabel=produk&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">🗑️ Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>👩‍💼 Data Pegawai</h2>
    <div class="add"><a href="tambah.php?tabel=pegawai" class="btn-custom">➕ Tambah Pegawai</a></div>
    <table class="table table-striped">
        <thead>
            <tr><th>ID</th><th>Nama</th><th>Jabatan</th><th>Gaji</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($pegawai as $pg): ?>
        <tr>
            <td><?= $pg['id_pegawai'] ?></td>
            <td><?= htmlspecialchars($pg['nama']) ?></td>
            <td><?= htmlspecialchars($pg['jabatan']) ?></td>
            <td>Rp <?= number_format($pg['gaji'], 0, ',', '.') ?></td>
            <td>
                <a href="edit.php?tabel=pegawai&id=<?= $pg['id_pegawai'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                <a href="hapus.php?tabel=pegawai&id=<?= $pg['id_pegawai'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">🗑️ Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>👥 Data Pelanggan</h2>
    <div class="add"><a href="tambah.php?tabel=pelanggan" class="btn-custom">➕ Tambah Pelanggan</a></div>
    <table class="table table-striped">
        <thead>
            <tr><th>ID</th><th>Nama</th><th>Email</th><th>No HP</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php foreach ($pelanggan as $pl): ?>
        <tr>
            <td><?= $pl['id'] ?></td>
            <td><?= htmlspecialchars($pl['nama']) ?></td>
            <td><?= htmlspecialchars($pl['email']) ?></td>
            <td><?= htmlspecialchars($pl['no_hp']) ?></td>
            <td>
                <a href="edit.php?tabel=pelanggan&id=<?= $pl['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                <a href="hapus.php?tabel=pelanggan&id=<?= $pl['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">🗑️ Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
