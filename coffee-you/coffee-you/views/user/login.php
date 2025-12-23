<main class="container auth-container">
    <h1>Login Pengguna</h1>

    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="alert">
            <?php 
                echo $_SESSION['flash_message'];
                unset($_SESSION['flash_message']);
            ?>
        </div>
    <?php endif; ?>

    <form method="post" action="controllers/user_login.php" class="card-form">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn-primary">Login</button>
        <p class="auth-link">Belum punya akun? <a href="index.php?page=register">Daftar sekarang</a></p>
    </form>
</main>
