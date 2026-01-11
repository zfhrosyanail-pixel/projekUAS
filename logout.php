<?php
session_start();

// Simpan pesan sebelum menghapus session
$full_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'User';

// Hapus semua session
session_unset();
session_destroy();

// Hapus cookie remember me jika ada
if (isset($_COOKIE['remember_user'])) {
    setcookie('remember_user', '', time() - 3600, "/");
}
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, "/");
}

// Start session baru untuk pesan
session_start();
$_SESSION['success_logout'] = "✅ Anda telah berhasil logout. Sampai jumpa, $full_name!";

// Redirect ke halaman login
header('Location: login.php');
exit();
?>