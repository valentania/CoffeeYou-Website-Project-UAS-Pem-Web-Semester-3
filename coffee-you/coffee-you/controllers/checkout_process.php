<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php?page=login");
    exit;
}

$user_id      = $_SESSION['user_id'];
$nama_pemesan = $_POST['nama_pemesan'] ?? '';
$no_wa        = $_POST['no_wa'] ?? '';
$alamat_meja  = $_POST['alamat_meja'] ?? '';

if ($nama_pemesan == '' || $no_wa == '') {
    $_SESSION['flash_message'] = "Nama dan nomor WA wajib diisi.";
    header("Location: ../index.php?page=checkout");
    exit;
}

// Ambil cart
$stmt = $koneksi->prepare("SELECT c.id, c.qty, m.id AS menu_id, m.harga
                           FROM cart c
                           JOIN menu m ON c.menu_id = m.id
                           WHERE c.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    $_SESSION['flash_message'] = "Keranjang kosong.";
    header("Location: ../index.php");
    exit;
}

$total = 0;
$items = [];
while ($row = $res->fetch_assoc()) {
    $subtotal = $row['qty'] * $row['harga'];
    $total += $subtotal;
    $items[] = $row;
}

// Simpan ke orders
$stmt = $koneksi->prepare("INSERT INTO orders (user_id, nama_pemesan, no_wa, alamat_meja, total_harga, status) VALUES (?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("isssi", $user_id, $nama_pemesan, $no_wa, $alamat_meja, $total);
$stmt->execute();
$order_id = $stmt->insert_id;

// Simpan order_items
$stmt_item = $koneksi->prepare("INSERT INTO order_items (order_id, menu_id, qty, harga) VALUES (?, ?, ?, ?)");
foreach ($items as $item) {
    $stmt_item->bind_param("iiii", $order_id, $item['menu_id'], $item['qty'], $item['harga']);
    $stmt_item->execute();
}

// Hapus cart
$stmt = $koneksi->prepare("DELETE FROM cart WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$_SESSION['flash_message'] = "Pesanan berhasil dibuat! Terima kasih. Nomor pesanan: #$order_id";
header("Location: ../index.php?page=orders");
exit;
