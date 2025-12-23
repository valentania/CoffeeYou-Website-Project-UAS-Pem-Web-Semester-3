<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $koneksi->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

$stmt = $koneksi->prepare("SELECT oi.qty, oi.harga, m.nama
                           FROM order_items oi
                           JOIN menu m ON oi.menu_id = m.id
                           WHERE oi.order_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$items = $stmt->get_result();
?>

<main class="container">
    <h1>Detail Pesanan #<?php echo $order['id']; ?></h1>

    <div class="order-detail-grid">
        <div class="order-info">
            <h2>Info Pelanggan</h2>
            <p><strong>Nama:</strong> <?php echo htmlspecialchars($order['nama_pemesan']); ?></p>
            <p><strong>No WA:</strong> <?php echo htmlspecialchars($order['no_wa']); ?></p>
            <p><strong>Alamat Meja:</strong> <?php echo htmlspecialchars($order['alamat_meja']); ?></p>
            <p><strong>Tanggal:</strong> <?php echo $order['created_at']; ?></p>
            <p><strong>Status:</strong> <span class="badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></p>

            <form method="post" action="controllers/order_update_status.php">
                <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                <label>Ubah Status</label>
                <select name="status">
                    <option value="pending"  <?php if($order['status']=='pending') echo 'selected'; ?>>Pending</option>
                    <option value="diproses" <?php if($order['status']=='diproses') echo 'selected'; ?>>Diproses</option>
                    <option value="siap"     <?php if($order['status']=='siap') echo 'selected'; ?>>Siap</option>
                    <option value="selesai"  <?php if($order['status']=='selesai') echo 'selected'; ?>>Selesai</option>
                </select>
                <button type="submit" class="btn-primary">Update Status</button>
            </form>
        </div>

        <div class="order-items">
            <h2>Item Pesanan</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($i = $items->fetch_assoc()): 
                        $subtotal = $i['qty'] * $i['harga'];
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($i['nama']); ?></td>
                            <td><?php echo $i['qty']; ?></td>
                            <td>Rp <?php echo number_format($i['harga'], 0, ',', '.'); ?></td>
                            <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                        </tr>
                    <?php endwhile; ?>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total</strong></td>
                        <td><strong>Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>
