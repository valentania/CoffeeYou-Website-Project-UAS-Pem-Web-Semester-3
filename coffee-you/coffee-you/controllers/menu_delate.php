<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin.php?page=login");
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$stmt = $koneksi->prepare("DELETE FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$_SESSION['flash_message'] = "Menu berhasil dihapus.";
header("Location: ../admin.php?page=menu");
exit;
