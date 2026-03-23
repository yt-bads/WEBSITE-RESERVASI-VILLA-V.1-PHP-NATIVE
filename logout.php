<?php
// File: logout.php

// Selalu mulai session untuk mengakses variabel session
session_start();

// Hapus semua variabel session
$_SESSION = array();

// Hancurkan session
session_destroy();

// Arahkan pengguna kembali ke halaman utama dengan parameter untuk notifikasi
header("Location: index.php?logout_success=1");
exit();
?>
