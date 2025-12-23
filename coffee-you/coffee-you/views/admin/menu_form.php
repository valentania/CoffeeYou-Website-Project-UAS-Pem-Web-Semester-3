<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$menu = [
    'nama' => '',
    'kategori' => 'makanan',
    'harga' => '',
    'deskripsi' => '',
    'gambar' => ''
];

if ($id > 0) {
    $stmt = $koneksi->prepare("SELECT * FROM menu WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $menu = $res->fetch_assoc();
    }
}
?>

<main class="container">
    <h1><?php echo $id ? 'Edit Menu' : 'Tambah Menu'; ?></h1>

    <form method="post" action="controllers/<?php echo $id ? 'menu_update.php' : 'menu_create.php'; ?>" enctype="multipart/form-data" class="card-form">
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
        <?php endif; ?>

        <label>Nama Menu</label>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($menu['nama']); ?>" required>

        <label>Kategori</label>
        <select name="kategori" required>
            <option value="makanan" <?php if($menu['kategori']=='makanan') echo 'selected'; ?>>Makanan</option>
            <option value="minuman" <?php if($menu['kategori']=='minuman') echo 'selected'; ?>>Minuman</option>
        </select>

        <label>Harga (Rp)</label>
        <input type="number" name="harga" value="<?php echo htmlspecialchars($menu['harga']); ?>" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="3"><?php echo htmlspecialchars($menu['deskripsi']); ?></textarea>

        <label>Gambar (jpg/png)</label>
        <input type="file" name="gambar">
        <?php if ($menu['gambar']): ?>
            <p>Gambar sekarang: <?php echo htmlspecialchars($menu['gambar']); ?></p>
        <?php endif; ?>

        <button type="submit" class="btn-primary">Simpan</button>
    </form>
</main>
