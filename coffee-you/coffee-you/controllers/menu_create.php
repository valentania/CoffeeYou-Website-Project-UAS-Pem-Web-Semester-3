<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin.php?page=login");
    exit;
}

$nama      = $_POST['nama'] ?? '';
$kategori  = $_POST['kategori'] ?? 'makanan';
$harga     = (int)($_POST['harga'] ?? 0);
$deskripsi = $_POST['deskripsi'] ?? '';
$gambar    = '';

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $gambar = time() . '_' . rand(1000,9999) . '.' . $ext;
    move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../uploads/' . $gambar);
}

$stmt = $koneksi->prepare("INSERT INTO menu (nama, kategori, harga, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssiss", $nama, $kategori, $harga, $deskripsi, $gambar);
$stmt->execute();

$_SESSION['flash_message'] = "Menu berhasil ditambahkan.";
header("Location: ../admin.php?page=menu");
exit;
