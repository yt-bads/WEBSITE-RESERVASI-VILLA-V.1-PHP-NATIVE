<?php
// File: includes/header.php
// Memastikan session hanya dimulai jika belum ada session yang aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memanggil file konfigurasi dan koneksi
// require_once 'config.php'; // Diasumsikan sudah ada jika menggunakan BASE_URL
require_once 'koneksi.php';

// --- LOGIKA UNTUK ACTIVE NAVBAR ---
// Dapatkan nama file dari halaman yang sedang diakses
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Villa Bragi - Reservasi Villa Eksklusif</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Kustom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body style="background-color: #F9F3ED;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand font-logo fs-4" href="index.php">Villa Bragi</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php if($current_page == 'index.php') echo 'active'; ?>" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if($current_page == 'villa.php' || $current_page == 'detail_villa.php') echo 'active'; ?>" href="villa.php">Villa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#kontak">Kontak</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    <a href="reservasi.php" class="btn btn-brand me-3">Reservasi</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php
                            $userId = $_SESSION['user_id'];
                            $result = $koneksi->query("SELECT nama_lengkap FROM users WHERE id = $userId");
                            $user = $result->fetch_assoc();
                            $namaUser = $user ? $user['nama_lengkap'] : 'User';
                        ?>
                        <div class="dropdown">
                            <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #104558; border-color: #FFAF20;">
                                Halo, <?php echo htmlspecialchars(explode(' ', $namaUser)[0]); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="profil.php">Detail Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
