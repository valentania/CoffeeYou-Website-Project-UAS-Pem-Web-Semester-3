<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $koneksi->prepare("SELECT id, nama, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    $_SESSION['flash_message'] = "Email atau password salah.";
    header("Location: ../index.php?page=login");
    exit;
}

$user = $res->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    $_SESSION['flash_message'] = "Email atau password salah.";
    header("Location: ../index.php?page=login");
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['nama'];

header("Location: ../index.php");
exit;
