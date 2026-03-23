<?php
// File: admin/index.php (Dashboard)
require_once 'templates/header.php';

// Query untuk mengambil data statistik
$total_villa = $koneksi->query("SELECT COUNT(id) as total FROM villa")->fetch_assoc()['total'];
$reservasi_pending = $koneksi->query("SELECT COUNT(id) as total FROM reservasi WHERE status_reservasi = 'pending'")->fetch_assoc()['total'];
$total_customer = $koneksi->query("SELECT COUNT(id) as total FROM users WHERE role = 'customer'")->fetch_assoc()['total'];
$total_reservasi = $koneksi->query("SELECT COUNT(id) as total FROM reservasi")->fetch_assoc()['total'];

?>
<style>
    .card-footer-link {
        display: block;
        padding: 0.5rem 1.25rem;
        margin: -0.75rem -1.25rem -0.75rem;
        /* Adjust padding to fill footer */
        color: rgba(0, 0, 0, 0.5);
        text-decoration: none;
        transition: color 0.2s;
    }

    .card-footer-link:hover {
        color: var(--primary-color);
    }
</style>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

    <!-- Baris untuk Kartu Statistik -->
    <div class="row">

        <!-- Kartu Total Villa -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 h-100 py-2 shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Villa</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?php echo $total_villa; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-house-door-fill fs-2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0">
                    <a href="kelola_villa.php" class="card-footer-link">
                        Lihat Detail
                        <i class="bi bi-caret-right" style="margin-left: -2px;"></i>
                        <i class="bi bi-caret-right" style="margin-left: -10px;"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Kartu Reservasi Pending -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 h-100 py-2 shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Reservasi Pending</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?php echo $reservasi_pending; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock-history fs-2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0">
                    <a href="kelola_reservasi.php" class="card-footer-link">
                        Lihat Detail
                        <i class="bi bi-caret-right" style="margin-left: -2px;"></i>
                        <i class="bi bi-caret-right" style="margin-left: -10px;"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Kartu Total Customer -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 h-100 py-2 shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Customer</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?php echo $total_customer; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people-fill fs-2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0">
                    <a href="kelola_users.php" class="card-footer-link">
                        Lihat Detail
                        <i class="bi bi-caret-right" style="margin-left: -2px;"></i>
                        <i class="bi bi-caret-right" style="margin-left: -10px;"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Kartu Total Reservasi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 h-100 py-2 shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Semua Reservasi</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?php echo $total_reservasi; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-check-fill fs-2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-top-0">
                    <a href="kelola_reservasi.php" class="card-footer-link">
                        Lihat Detail
                        <i class="bi bi-caret-right" style="margin-left: -2px;"></i>
                        <i class="bi bi-caret-right" style="margin-left: -10px;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'templates/footer.php';
?>