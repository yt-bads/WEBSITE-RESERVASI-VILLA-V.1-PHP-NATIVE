<?php
// File: admin/auth_admin.php
// Skrip ini akan dipanggil di setiap awal halaman admin
// untuk memastikan hanya admin yang bisa mengakses.

// Memastikan session hanya dimulai jika belum ada session yang aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login DAN rolenya adalah 'admin'
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    // Jika tidak, tendang user ke halaman login dengan pesan error
    $_SESSION['error_message'] = "Anda tidak memiliki hak akses untuk halaman ini.";
    header("Location: ../login.php"); // ../ untuk keluar dari folder admin
    exit();
}
?>
