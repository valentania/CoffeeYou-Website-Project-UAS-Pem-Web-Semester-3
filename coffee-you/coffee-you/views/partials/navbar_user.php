<header class="navbar">
    <div class="navbar-brand">
        <span class="logo">Café Online</span>
    </div>
    <button class="navbar-toggle" onclick="toggleMenu()">☰</button>
    <nav class="navbar-menu" id="navbarMenu">
        <a href="index.php">Menu</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="index.php?page=cart">Keranjang</a>
            <a href="index.php?page=orders">History Pesanan</a>
            <a href="controllers/user_logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a>
        <?php else: ?>
            <a href="index.php?page=login">Login</a>
            <a href="index.php?page=register">Register</a>
        <?php endif; ?>
    </nav>
</header>
