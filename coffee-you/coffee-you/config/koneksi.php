<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "coffeeyou"; // ← sudah diubah

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_errno) {
    die("Gagal koneksi MySQL: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8");
?>
