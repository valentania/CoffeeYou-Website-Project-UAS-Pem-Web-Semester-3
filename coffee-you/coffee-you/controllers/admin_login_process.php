<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $koneksi->prepare("SELECT id, username, password FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    $_SESSION['flash_message'] = "Username atau password salah.";
    header("Location: ../admin.php?page=login");
    exit;
}

$admin = $res->fetch_assoc();

if ($password !== $admin['password']) {
    $_SESSION['flash_message'] = "Username atau password salah.";
    header("Location: ../admin.php?page=login");
    exit;
}

$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_username'] = $admin['username'];

header("Location: ../admin.php?page=dashboard");
exit;
