<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin Café</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="admin-login-body">
    <main class="container auth-container">
        <h1>Login Admin</h1>

        <?php
        session_start();
        if (isset($_SESSION['flash_message'])): ?>
            <div class="alert">
                <?php
                    echo $_SESSION['flash_message'];
                    unset($_SESSION['flash_message']);
                ?>
            </div>
        <?php endif; ?>

        <form method="post" action="controllers/admin_login_process.php" class="card-form">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn-primary">Login</button>
        </form>
    </main>
</body>
</html>
