<?php
if (!isset($koneksi)) {
    require_once __DIR__ . '/../../config/koneksi.php';
}

$sql = "SELECT * FROM menu ORDER BY kategori, nama";
$result = $koneksi->query($sql);
?>

<main class="container">
    <h1>Menu Café</h1>

    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="alert">
            <?php 
                echo $_SESSION['flash_message'];
                unset($_SESSION['flash_message']);
            ?>
        </div>
    <?php endif; ?>

    <div class="menu-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="menu-card">
                <div class="menu-image">
                    <?php if (!empty($row['gambar'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($row['gambar']); ?>" alt="<?php echo htmlspecialchars($row['nama']); ?>">
                    <?php else: ?>
                        <div class="menu-placeholder">No Image</div>
                    <?php endif; ?>
                </div>
                <div class="menu-body">
                    <span class="menu-category"><?php echo ucfirst($row['kategori']); ?></span>
                    <h3><?php echo htmlspecialchars($row['nama']); ?></h3>
                    <p class="menu-desc"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
                    <p class="menu-price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                    <form method="post" action="controllers/add_to_cart.php">
                        <input type="hidden" name="menu_id" value="<?php echo $row['id']; ?>">
                        <div class="qty-row">
                            <label>Qty</label>
                            <input type="number" name="qty" value="1" min="1" required>
                        </div>
                        <button type="submit" class="btn-primary">Tambah ke Keranjang</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</main>
