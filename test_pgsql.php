<?php
$host = "localhost";
$port = "5432";
$dbname = "hara_project_UTSpmweb"; // pastikan sesuai nama database di pgAdmin
$user = "postgres";
$pass = "12345678"; // ganti sesuai password akun postgres kamu

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $db = new PDO($dsn, $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Koneksi ke PostgreSQL BERHASIL!";
} catch (PDOException $e) {
    echo "❌ Gagal koneksi PostgreSQL: " . $e->getMessage();
}
?>
