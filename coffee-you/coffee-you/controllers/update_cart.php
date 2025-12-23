<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php?page=login");
    exit;
}

$qtys  = $_POST['qty'] ?? [];
$hapus = $_POST['hapus'] ?? [];

foreach ($qtys as $cart_id => $qty) {
    $cart_id = (int)$cart_id;
    $qty = (int)$qty;
    if ($qty <= 0) {
        $stmt = $koneksi->prepare("DELETE FROM cart WHERE id = ?");
        $stmt->bind_param("i", $cart_id);
        $stmt->execute();
    } else {
        $stmt = $koneksi->prepare("UPDATE cart SET qty = ? WHERE id = ?");
        $stmt->bind_param("ii", $qty, $cart_id);
        $stmt->execute();
    }
}

if (!empty($hapus)) {
    foreach ($hapus as $cart_id) {
        $cart_id = (int)$cart_id;
        $stmt = $koneksi->prepare("DELETE FROM cart WHERE id = ?");
        $stmt->bind_param("i", $cart_id);
        $stmt->execute();
    }
}

$_SESSION['flash_message'] = "Keranjang diperbarui.";
header("Location: ../index.php?page=cart");
exit;
