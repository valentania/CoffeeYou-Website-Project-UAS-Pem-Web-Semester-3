<?php
$result = $koneksi->query("SELECT * FROM menu ORDER BY kategori, nama");
?>

<main class="container">
    <div class="header-row">
        <h1>Kelola Menu</h1>
        <a href="admin.php?page=menu_form" class="btn-primary">+ Tambah Menu</a>
    </div>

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
                <th>Gambar</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($m = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php if ($m['gambar']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($m['gambar']); ?>" class="thumb">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($m['nama']); ?></td>
                    <td><?php echo ucfirst($m['kategori']); ?></td>
                    <td>Rp <?php echo number_format($m['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo htmlspecialchars($m['deskripsi']); ?></td>
                    <td>
                        <a href="admin.php?page=menu_form&id=<?php echo $m['id']; ?>" class="btn-small">Edit</a>
                        <a href="controllers/menu_delete.php?id=<?php echo $m['id']; ?>" class="btn-small btn-danger" onclick="return confirm('Hapus menu ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</main>
