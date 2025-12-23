<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<main class="container">
    <h1>History Pesanan</h1>

    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="alert">
            <?php 
                echo $_SESSION['flash_message'];
                unset($_SESSION['flash_message']);
            ?>
        </div>
    <?php endif; ?>

    <?php if ($orders->num_rows == 0): ?>
        <p>Belum ada pesanan.</p>
    <?php else: ?>
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Nama Pemesan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($o = $orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $o['id']; ?></td>
                            <td><?php echo $o['created_at']; ?></td>
                            <td><?php echo htmlspecialchars($o['nama_pemesan']); ?></td>
                            <td>Rp <?php echo number_format($o['total_harga'], 0, ',', '.'); ?></td>
                            <td><span class="badge status-<?php echo $o['status']; ?>"><?php echo ucfirst($o['status']); ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
