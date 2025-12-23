<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin.php?page=login");
    exit;
}

$id        = (int)($_POST['id'] ?? 0);
$nama      = $_POST['nama'] ?? '';
$kategori  = $_POST['kategori'] ?? 'makanan';
$harga     = (int)($_POST['harga'] ?? 0);
$deskripsi = $_POST['deskripsi'] ?? '';

$stmt = $koneksi->prepare("SELECT gambar FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$old = $stmt->get_result()->fetch_assoc();
$gambar = $old['gambar'];

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $newName = time() . '_' . rand(1000,9999) . '.' . $ext;
    move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../uploads/' . $newName);
    $gambar = $newName;
}

$stmt = $koneksi->prepare("UPDATE menu SET nama=?, kategori=?, harga=?, deskripsi=?, gambar=? WHERE id=?");
$stmt->bind_param("ssissi", $nama, $kategori, $harga, $deskripsi, $gambar, $id);
$stmt->execute();

$_SESSION['flash_message'] = "Menu berhasil diupdate.";
header("Location: ../admin.php?page=menu");
exit;
