<?php
// File: detail_villa.php
// Halaman untuk menampilkan detail satu villa
require_once 'includes/header.php';

// Cek apakah ada ID villa di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Jika tidak ada ID, arahkan kembali ke halaman villa
    header("Location: villa.php");
    exit();
}

$id_villa = intval($_GET['id']);

// Ambil data villa dari database berdasarkan ID
$stmt = $koneksi->prepare("SELECT * FROM villa WHERE id = ?");
$stmt->bind_param("i", $id_villa);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Jika villa dengan ID tersebut tidak ditemukan
    echo "<div class='container section-padding text-center'><h2>Villa tidak ditemukan.</h2><a href='villa.php' class='btn btn-brand'>Kembali ke Daftar Villa</a></div>";
    require_once 'includes/footer.php';
    exit();
}

$villa = $result->fetch_assoc();
$stmt->close();
?>

<div class="container section-padding">
    <div class="row g-5">
        <!-- Kolom Gambar Villa -->
        <div class="col-lg-7">
            <!-- Menggunakan folder /uploads/ -->
            <img src="uploads/<?php echo htmlspecialchars($villa['gambar_utama']); ?>" 
                 class="img-fluid rounded-3 shadow-lg" 
                 alt="Gambar <?php echo htmlspecialchars($villa['nama_villa']); ?>"
                 onerror="this.onerror=null;this.src='https://placehold.co/800x600/CCCCCC/FFFFFF?text=Gambar+Rusak';">
        </div>

        <!-- Kolom Informasi & Pemesanan -->
        <div class="col-lg-5">
            <h1 style="color: var(--primary-color);"><?php echo htmlspecialchars($villa['nama_villa']); ?></h1>
            <p class="text-muted fs-5"><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($villa['lokasi']); ?></p>
            
            <div class="card-price fs-3 my-3">
                Rp <?php echo number_format($villa['harga_per_malam'], 0, ',', '.'); ?> <span class="fs-6 text-muted">/ malam</span>
            </div>

            <p><?php echo nl2br(htmlspecialchars($villa['deskripsi'])); ?></p>

            <hr>

            <h4 class="mt-4" style="color: var(--primary-color);">Fasilitas Utama</h4>
            <ul class="list-unstyled">
                <?php 
                $fasilitas = explode(',', $villa['fasilitas']);
                foreach($fasilitas as $f): ?>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i><?php echo htmlspecialchars(trim($f)); ?></li>
                <?php endforeach; ?>
            </ul>

            <h4 class="mt-4" style="color: var(--primary-color);">Kapasitas</h4>
            <p><i class="bi bi-people-fill me-2"></i>Maksimal <?php echo htmlspecialchars($villa['kapasitas']); ?> orang</p>

            <div class="d-grid gap-2 mt-4">
                <a href="reservasi.php?villa_id=<?php echo $villa['id']; ?>" class="btn btn-brand btn-lg">Pesan Sekarang</a>
            </div>
        </div>
    </div>
</div>

<?php
// Memanggil footer
require_once 'includes/footer.php';
?>
