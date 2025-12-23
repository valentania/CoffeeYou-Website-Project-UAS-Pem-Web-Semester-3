<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id, c.qty, m.nama, m.harga
        FROM cart c
        JOIN menu m ON c.menu_id = m.id
        WHERE c.user_id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
$items = [];
while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['qty'] * $row['harga'];
    $total += $row['subtotal'];
    $items[] = $row;
}
?>

<main class="container">
    <h1>Checkout</h1>

    <?php if (empty($items)): ?>
        <p>Keranjang kosong. <a href="index.php">Belanja dulu</a></p>
    <?php else: ?>
        <div class="checkout-grid">
            <div class="checkout-summary">
                <h2>Ringkasan Pesanan</h2>
                <ul>
                    <?php foreach ($items as $item): ?>
                        <li>
                            <?php echo htmlspecialchars($item['nama']); ?> x <?php echo $item['qty']; ?>
                            <span>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="checkout-total">
                    Total: <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                </p>
            </div>

            <div class="checkout-form">
                <h2>Data Pemesan</h2>
                <form method="post" action="/coffee-you/controllers/checkout_process.php">
                <div class="form-group">
                    <label>Nama Pemesan</label>
                    <input type="text" name="nama_pemesan" required>
                </div>

                <div class="form-group">
                    <label>Nomor WhatsApp</label>
                    <input type="text" name="no_wa" required>
                </div>

                <div class="form-group">
                    <label>Alamat Meja (jika dine-in)</label>
                    <input type="text" name="alamat_meja" placeholder="Contoh: Meja A3">
                </div>


                    <button type="submit" class="btn-primary">Buat Pesanan</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</main>
