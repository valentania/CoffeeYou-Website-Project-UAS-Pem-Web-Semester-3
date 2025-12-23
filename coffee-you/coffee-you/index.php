<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

include __DIR__ . '/views/partials/header.php';
include __DIR__ . '/views/partials/navbar_user.php';

switch ($page) {
    case 'register':
        include __DIR__ . '/views/user/register.php';
        break;
    case 'login':
        include __DIR__ . '/views/user/login.php';
        break;
    case 'cart':
        include __DIR__ . '/views/user/cart.php';
        break;
    case 'checkout':
        include __DIR__ . '/views/user/checkout.php';
        break;
    case 'orders':
        include __DIR__ . '/views/user/orders_history.php';
        break;
    default:
        include __DIR__ . '/views/user/home.php';
        break;
}

include __DIR__ . '/views/partials/footer.php';
?>
