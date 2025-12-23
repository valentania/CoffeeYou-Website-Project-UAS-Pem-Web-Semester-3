<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

// Khusus halaman login admin, jangan paksa login dulu
if ($page === 'login') {
    include __DIR__ . '/views/admin/login.php';
    exit;
}

// Halaman lain wajib login admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin.php?page=login");
    exit;
}

include __DIR__ . '/views/partials/header.php';
include __DIR__ . '/views/partials/navbar_admin.php';

switch ($page) {
    case 'dashboard':
        include __DIR__ . '/views/admin/dashboard.php';
        break;
    case 'menu':
        include __DIR__ . '/views/admin/menu_list.php';
        break;
    case 'menu_form':
        include __DIR__ . '/views/admin/menu_form.php';
        break;
    case 'orders':
        include __DIR__ . '/views/admin/orders_list.php';
        break;
    case 'order_detail':
        include __DIR__ . '/views/admin/order_detail.php';
        break;
    default:
        include __DIR__ . '/views/admin/dashboard.php';
        break;
}

include __DIR__ . '/views/partials/footer.php';
?>
