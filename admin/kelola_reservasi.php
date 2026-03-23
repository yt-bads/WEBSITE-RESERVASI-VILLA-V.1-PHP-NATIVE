<?php
// File: admin/kelola_reservasi.php
require_once 'templates/header.php';

$errors = [];
$success_message = '';

// Proses UPDATE status reservasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id_reservasi = intval($_POST['id_reservasi']);
    $status_baru = $_POST['status_reservasi'];
    
    $allowed_statuses = ['pending', 'dikonfirmasi', 'dibatalkan', 'selesai'];
    if (in_array($status_baru, $allowed_statuses)) {
        $stmt = $koneksi->prepare("UPDATE reservasi SET status_reservasi = ? WHERE id = ?");
        $stmt->bind_param("si", $status_baru, $id_reservasi);
        if ($stmt->execute()) {
            $success_message = "Status reservasi #" . $id_reservasi . " berhasil diperbarui.";
        } else {
            $errors[] = "Gagal memperbarui status.";
        }
        $stmt->close();
    } else {
        $errors[] = "Status yang dipilih tidak valid.";
    }
}

// Query untuk mengambil semua data reservasi
$query_reservasi = "
    SELECT 
        r.id, u.nama_lengkap AS nama_customer, v.nama_villa, 
        r.tanggal_checkin, r.tanggal_checkout, r.total_harga, 
        r.status_reservasi, r.bukti_pembayaran
    FROM reservasi r
    JOIN users u ON r.id_user = u.id
    JOIN villa v ON r.id_villa = v.id
    ORDER BY 
        CASE
            WHEN r.status_reservasi = 'pending' THEN 1
            WHEN r.status_reservasi = 'dikonfirmasi' THEN 2
            WHEN r.status_reservasi = 'selesai' THEN 3
            WHEN r.status_reservasi = 'dibatalkan' THEN 4
            ELSE 5
        END,
        r.tanggal_reservasi DESC
";
$result_reservasi = $koneksi->query($query_reservasi);

?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Reservasi</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?><p class="mb-0"><?php echo $error; ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Reservasi Pelanggan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Villa</th>
                            <th>Check-in</th>
                            <th>Bukti Bayar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result_reservasi->num_rows > 0): ?>
                            <?php while($reservasi = $result_reservasi->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $reservasi['id']; ?></td>
                                    <td><?php echo htmlspecialchars($reservasi['nama_customer']); ?></td>
                                    <td><?php echo htmlspecialchars($reservasi['nama_villa']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($reservasi['tanggal_checkin'])); ?></td>
                                    <td>
                                        <?php if (!empty($reservasi['bukti_pembayaran'])): ?>
                                            <a href="../uploads/bukti_pembayaran/<?php echo htmlspecialchars($reservasi['bukti_pembayaran']); ?>" target="_blank" class="btn btn-info btn-sm">Lihat</a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                            $status = $reservasi['status_reservasi'];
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
                                    <td>
                                        <form method="POST" action="kelola_reservasi.php" class="d-flex align-items-center">
                                            <input type="hidden" name="id_reservasi" value="<?php echo $reservasi['id']; ?>">
                                            <select name="status_reservasi" class="form-select form-select-sm me-2" style="width: 150px;">
                                                <option value="pending" <?php if($status == 'pending') echo 'selected'; ?>>Pending</option>
                                                <option value="dikonfirmasi" <?php if($status == 'dikonfirmasi') echo 'selected'; ?>>Konfirmasi</option>
                                                <option value="dibatalkan" <?php if($status == 'dibatalkan') echo 'selected'; ?>>Batalkan</option>
                                                <option value="selesai" <?php if($status == 'selesai') echo 'selected'; ?>>Selesai</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-primary btn-sm"><i class="bi bi-check-lg"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data reservasi.</td>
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
