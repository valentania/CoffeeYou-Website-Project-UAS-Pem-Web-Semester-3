<?php
// Hitung beberapa statistik sederhana
$count_menu = $koneksi->query("SELECT COUNT(*) AS jml FROM menu")->fetch_assoc()['jml'];
$count_orders = $koneksi->query("SELECT COUNT(*) AS jml FROM orders")->fetch_assoc()['jml'];
$count_pending = $koneksi->query("SELECT COUNT(*) AS jml FROM orders WHERE status='pending'")->fetch_assoc()['jml'];
?>

<main class="container">
    <h1>Dashboard Admin</h1>
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Menu</h3>
            <p><?php echo $count_menu; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Pesanan</h3>
            <p><?php echo $count_orders; ?></p>
        </div>
        <div class="stat-card">
            <h3>Pending</h3>
            <p><?php echo $count_pending; ?></p>
        </div>
    </div>
</main>
