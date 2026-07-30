<?php
// ambil brankas nya
require_once "brankas.php";

// ambil barang brankas
$host = DB_HOST;
$user = DB_USER;
$pass = DB_PASS;
$db   = DB_NAME;

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>