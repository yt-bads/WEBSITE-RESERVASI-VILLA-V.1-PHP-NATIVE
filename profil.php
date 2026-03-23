<?php
// File: profil.php
// Halaman profil untuk customer
require_once 'includes/header.php';

// Proteksi halaman: hanya user yang sudah login yang bisa akses
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user dari database
$stmt_user = $koneksi->prepare("SELECT nama_lengkap, username, email, no_telepon FROM users WHERE id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

// Ambil riwayat reservasi user
$query_reservasi = "
    SELECT r.id, v.nama_villa, r.tanggal_checkin, r.tanggal_checkout, r.total_harga, r.status_reservasi
    FROM reservasi r
    JOIN villa v ON r.id_villa = v.id
    WHERE r.id_user = ?
    ORDER BY r.tanggal_reservasi DESC
";
$stmt_reservasi = $koneksi->prepare($query_reservasi);
$stmt_reservasi->bind_param("i", $user_id);
$stmt_reservasi->execute();
$result_reservasi = $stmt_reservasi->get_result();

?>

<style>
    .profile-card {
        background-color: var(--white);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.08);
    }
    .table-responsive {
        margin-top: 2rem;
    }
    .status-badge {
        font-size: 0.9em;
        padding: 0.5em 0.8em;
        border-radius: 50px;
    }
    .status-pending { background-color: #ffc107; color: #333; }
    .status-dikonfirmasi { background-color: #198754; color: white; }
    .status-dibatalkan { background-color: #dc3545; color: white; }
    .status-selesai { background-color: #6c757d; color: white; }
</style>

<div class="container section-padding">
    <div class="row">
        <div class="col-md-4">
            <div class="profile-card text-center">
                <i class="bi bi-person-circle" style="font-size: 80px; color: var(--primary-color);"></i>
                <h4 class="mt-3"><?php echo htmlspecialchars($user['nama_lengkap']); ?></h4>
                <p class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></p>
                <hr>
                <p class="text-start"><i class="bi bi-envelope-fill me-2"></i><?php echo htmlspecialchars($user['email']); ?></p>
                <p class="text-start"><i class="bi bi-telephone-fill me-2"></i><?php echo htmlspecialchars($user['no_telepon']); ?></p>
                <a href="#" class="btn btn-outline-secondary btn-sm mt-2">Edit Profil (Segera Hadir)</a>
            </div>
        </div>
        <div class="col-md-8">
            <div class="profile-card">
                <h3>Riwayat Reservasi Saya</h3>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Villa</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result_reservasi->num_rows > 0): ?>
                                <?php while($reservasi = $result_reservasi->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($reservasi['nama_villa']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($reservasi['tanggal_checkin'])); ?></td>
                                        <td><?php echo date('d M Y', strtotime($reservasi['tanggal_checkout'])); ?></td>
                                        <td>Rp <?php echo number_format($reservasi['total_harga'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php
                                                $status = $reservasi['status_reservasi'];
                                                $badge_class = 'status-' . strtolower($status);
                                                echo "<span class='badge $badge_class'>" . htmlspecialchars(ucfirst($status)) . "</span>";
                                            ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">Anda belum memiliki riwayat reservasi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$stmt_reservasi->close();
require_once 'includes/footer.php';
?>
