<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

$nama = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($nama == '' || $email == '' || $password == '') {
    $_SESSION['flash_message'] = "Semua field wajib diisi.";
    header("Location: ../index.php?page=register");
    exit;
}

// Cek email sudah dipakai
$stmt = $koneksi->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
    $_SESSION['flash_message'] = "Email sudah terdaftar.";
    header("Location: ../index.php?page=register");
    exit;
}

$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $koneksi->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nama, $email, $hash);
$stmt->execute();

$_SESSION['flash_message'] = "Registrasi berhasil, silakan login.";
header("Location: ../index.php?page=login");
exit;
