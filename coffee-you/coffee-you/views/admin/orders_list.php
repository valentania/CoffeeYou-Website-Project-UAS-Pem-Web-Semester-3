<?php
$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$orders = $koneksi->query($sql);
?>

<main class="container">
    <h1>Pesanan Masuk</h1>

    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="alert">
            <?php 
                echo $_SESSION['flash_message'];
                unset($_SESSION['flash_message']);
            ?>
        </div>
    <?php endif; ?>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>No WA</th>
                <th>Total</th>
                <th>Status</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($o = $orders->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $o['id']; ?></td>
                    <td><?php echo $o['created_at']; ?></td>
                    <td><?php echo htmlspecialchars($o['nama_pemesan']); ?></td>
                    <td><?php echo htmlspecialchars($o['no_wa']); ?></td>
                    <td>Rp <?php echo number_format($o['total_harga'], 0, ',', '.'); ?></td>
                    <td><span class="badge status-<?php echo $o['status']; ?>"><?php echo ucfirst($o['status']); ?></span></td>
                    <td><a href="admin.php?page=order_detail&id=<?php echo $o['id']; ?>" class="btn-small">Lihat</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</main>
