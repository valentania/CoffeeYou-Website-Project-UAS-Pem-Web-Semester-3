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
?>

<main class="container">
    <h1>Keranjang Belanja</h1>

    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="alert">
            <?php 
                echo $_SESSION['flash_message'];
                unset($_SESSION['flash_message']);
            ?>
        </div>
    <?php endif; ?>

    <form method="post" action="controllers/update_cart.php">
        <table class="table">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Hapus</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): 
                    $subtotal = $row['harga'] * $row['qty'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <input type="number" name="qty[<?php echo $row['id']; ?>]" value="<?php echo $row['qty']; ?>" min="0">
                    </td>
                    <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                    <td><input type="checkbox" name="hapus[]" value="<?php echo $row['id']; ?>"></td>
                </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="3" class="text-right"><strong>Total</strong></td>
                    <td colspan="2"><strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <div class="cart-actions">
            <button type="submit" class="btn-secondary">Update Keranjang</button>
            <?php if ($total > 0): ?>
                <a href="index.php?page=checkout" class="btn-primary">Lanjut ke Checkout</a>
            <?php endif; ?>
        </div>
    </form>
</main>
