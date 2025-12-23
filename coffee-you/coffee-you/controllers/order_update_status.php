<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin.php?page=login");
    exit;
}

$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? 'pending';

$stmt = $koneksi->prepare("UPDATE orders SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();

$_SESSION['flash_message'] = "Status pesanan #$id diperbarui menjadi $status.";
header("Location: ../admin.php?page=order_detail&id=".$id);
exit;
