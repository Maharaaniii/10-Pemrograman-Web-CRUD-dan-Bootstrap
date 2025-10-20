<?php
$host = "localhost";
$dbname = "hara_project_UTSpmweb"; // nama database kamu
$user = "postgres";
$pass = "12345678"; // password PostgreSQL kamu

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Gagal koneksi PostgreSQL: " . $e->getMessage());
}
?>
