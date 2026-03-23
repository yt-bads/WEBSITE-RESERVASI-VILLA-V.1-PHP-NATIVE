<?php
require_once 'templates/header.php';

// --- LOGIKA UNTUK FILTER TANGGAL ---
// Atur tanggal default ke bulan ini jika tidak ada tanggal yang dipilih
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');

// Pastikan format tanggal valid untuk query
$start_date_sql = date('Y-m-d 00:00:00', strtotime($start_date));
$end_date_sql = date('Y-m-d 23:59:59', strtotime($end_date));

// --- QUERY DATA UNTUK LAPORAN ---

// Query untuk ringkasan (hanya hitung pendapatan dari reservasi yang dikonfirmasi atau selesai)
$stmt_summary = $koneksi->prepare("SELECT COUNT(id) as total_reservasi, SUM(total_harga) as total_pendapatan FROM reservasi WHERE status_reservasi IN ('dikonfirmasi', 'selesai') AND tanggal_checkin BETWEEN ? AND ?");
$stmt_summary->bind_param("ss", $start_date, $end_date);
$stmt_summary->execute();
$summary = $stmt_summary->get_result()->fetch_assoc();
$total_pendapatan = $summary['total_pendapatan'] ?? 0;
$total_reservasi_sukses = $summary['total_reservasi'] ?? 0;

// Query untuk detail tabel (tampilkan semua status)
$stmt_details = $koneksi->prepare("SELECT r.id, u.nama_lengkap, v.nama_villa, r.tanggal_checkin, r.tanggal_checkout, r.total_harga, r.status_reservasi FROM reservasi r JOIN users u ON r.id_user = u.id JOIN villa v ON r.id_villa = v.id WHERE r.tanggal_checkin BETWEEN ? AND ? ORDER BY r.tanggal_checkin DESC");
$stmt_details->bind_param("ss", $start_date, $end_date);
$stmt_details->execute();
$details_result = $stmt_details->get_result();

?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Laporan Reservasi</h1>

    <!-- Filter Card -->
    <div class="card shadow mb-4 filter-card">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Filter Laporan Berdasarkan Tanggal Check-in</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="laporan.php" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="start_date" class="form-label">Dari Tanggal</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $start_date; ?>">
                </div>
                <div class="col-md-5">
                    <label for="end_date" class="form-label">Sampai Tanggal</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date; ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row">
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-start border-success border-4 h-100 py-2 shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Pendapatan (Sukses)</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-cash-coin fs-2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-start border-info border-4 h-100 py-2 shadow">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Jumlah Reservasi (Sukses)</div>
                            <div class="h5 mb-0 fw-bold text-gray-800"><?php echo $total_reservasi_sukses; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-check-fill fs-2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Laporan Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Detail Laporan Periode <?php echo date('d M Y', strtotime($start_date)); ?> - <?php echo date('d M Y', strtotime($end_date)); ?></h6>
            <button class="btn btn-secondary btn-sm btn-print" onclick="window.print()"><i class="bi bi-printer-fill me-2"></i>Cetak Laporan</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Villa</th>
                            <th>Tgl Check-in</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($details_result->num_rows > 0): ?>
                            <?php while($row = $details_result->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_villa']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['tanggal_checkin'])); ?></td>
                                    <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                    <td>
                                        <?php
                                            $status = $row['status_reservasi'];
                                            $badge_class = '';
                                            switch ($status) {
                                                case 'pending': $badge_class = 'bg-warning text-dark'; break;
                                                case 'dikonfirmasi': $badge_class = 'bg-success'; break;
                                                case 'dibatalkan': $badge_class = 'bg-danger'; break;
                                                case 'selesai': $badge_class = 'bg-secondary'; break;
                                            }
                                            echo "<span class='badge " . $badge_class . "'>" . htmlspecialchars(ucfirst($status)) . "</span>";
                                        ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data reservasi pada periode ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'templates/footer.php';
?>
