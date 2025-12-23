<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash_message'] = "Silakan login terlebih dahulu.";
    header("Location: ../index.php?page=login");
    exit;
}

$user_id = $_SESSION['user_id'];
$menu_id = (int)($_POST['menu_id'] ?? 0);
$qty     = (int)($_POST['qty'] ?? 1);

if ($menu_id <= 0 || $qty <= 0) {
    $_SESSION['flash_message'] = "Data tidak valid.";
    header("Location: ../index.php");
    exit;
}

// Cek apakah sudah ada di cart, kalau ada update qty
$stmt = $koneksi->prepare("SELECT id, qty FROM cart WHERE user_id = ? AND menu_id = ?");
$stmt->bind_param("ii", $user_id, $menu_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $new_qty = $row['qty'] + $qty;
    $stmt = $koneksi->prepare("UPDATE cart SET qty = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_qty, $row['id']);
    $stmt->execute();
} else {
    $stmt = $koneksi->prepare("INSERT INTO cart (user_id, menu_id, qty) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $user_id, $menu_id, $qty);
    $stmt->execute();
}

$_SESSION['flash_message'] = "Menu ditambahkan ke keranjang.";
header("Location: ../index.php");
exit;
