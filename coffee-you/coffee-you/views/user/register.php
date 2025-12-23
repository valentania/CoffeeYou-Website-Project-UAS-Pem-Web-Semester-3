<main class="container auth-container">
    <h1>Registrasi Pengguna</h1>
    <form method="post" action="controllers/user_register.php" class="card-form">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn-primary">Daftar</button>
        <p class="auth-link">Sudah punya akun? <a href="index.php?page=login">Login di sini</a></p>
    </form>
</main>
