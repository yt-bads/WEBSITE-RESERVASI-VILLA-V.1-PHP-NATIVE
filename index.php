<?php
// File: index.php (Halaman Utama)
// Memanggil header
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1>Temukan Ketenangan di Villa Impian Anda</h1>
                <p>Jelajahi koleksi villa eksklusif kami yang menawarkan kemewahan, kenyamanan, dan pemandangan tak terlupakan. Pesan sekarang dan ciptakan momen berharga.</p>
                <a href="villa.php" class="btn btn-brand">Lihat Semua Villa</a>
            </div>
        </div>
    </div>
</section>

<!-- Villa Unggulan Section -->
<section id="villa" class="section-padding">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <h2 class="section-title">Villa Unggulan Kami</h2>
                <p>Pilihan terbaik untuk liburan Anda, dipilih secara khusus oleh tim kami.</p>
            </div>
        </div>
        <div class="row g-4 mt-4">
            <?php
            $query_villa = "SELECT * FROM villa LIMIT 3";
            $result_villa = $koneksi->query($query_villa);
            if ($result_villa->num_rows > 0):
                while($villa = $result_villa->fetch_assoc()):
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="card card-villa h-100">
                    <!-- PERBAIKAN FINAL: Menggunakan folder /uploads/ -->
                    <img src="uploads/<?php echo htmlspecialchars($villa['gambar_utama']); ?>" 
                         class="card-img-top" 
                         alt="Gambar <?php echo htmlspecialchars($villa['nama_villa']); ?>"
                         onerror="this.onerror=null;this.src='https://placehold.co/600x400/CCCCCC/FFFFFF?text=Gambar+Rusak';"
                         style="height: 250px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($villa['nama_villa']); ?></h5>
                        <p class="card-text text-muted"><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($villa['lokasi']); ?></p>
                        <div class="mt-auto">
                            <p class="card-price">Rp <?php echo number_format($villa['harga_per_malam'], 0, ',', '.'); ?> / malam</p>
                            <a href="detail_villa.php?id=<?php echo $villa['id']; ?>" class="btn btn-brand w-100">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
</section>

<!-- Sisa kode halaman sama seperti sebelumnya -->
<section id="tentang" class="section-padding" style="background-color: #FFFFFF;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Tentang Villa Bragi</h2>
                <p>Villa Bragi adalah penyedia layanan reservasi villa premium yang berdedikasi untuk 
                    memberikan pengalaman menginap terbaik bagi para pelanggan kami. Kami percaya bahwa 
                    setiap perjalanan harus diisi dengan kenangan indah, dan tempat Anda menginap adalah 
                    bagian terpenting dari perjalanan tersebut.</p>
                <a href="villa.php" class="btn btn-brand me-3">Reservasi</a>
            </div>
            <div class="col-lg-6 text-center">
                <img style="height: 30rem;" src="uploads/villa_asri_puncak.jpg" class="img-fluid rounded-3" alt="Tentang Villa Bragi">
            </div>
        </div>
    </div>
</section>
<section id="kontak" class="section-padding">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <h2 class="section-title">Hubungi Kami</h2>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-lg-6">
                <h4>Informasi Kontak</h4>
                <p><i class="bi bi-instagram me-2"></i> @villabragi.ig</p>
                <p><i class="bi bi-tiktok me-2"></i> @villabragi.tt</p>
                <p><i class="bi bi-telephone-fill me-2"></i> (021) 123-4567</p>
                <p><i class="bi bi-envelope-fill me-2"></i> kontak@villabragi.com</p>
                <p><i class="bi bi-geo-alt-fill me-2"></i> Jl. Bhayangkara No. 1, Kota Serang, Indonesia</p>
            </div>
            <div class="col-lg-6">
                <form action="proses_kontak.php" method="POST">
                    <div class="mb-3"><input type="text" class="form-control" name="nama" placeholder="Nama Anda" required></div>
                    <div class="mb-3"><input type="email" class="form-control" name="email" placeholder="Email Anda" required></div>
                    <div class="mb-3"><textarea class="form-control" name="pesan" rows="4" placeholder="Pesan Anda" required></textarea></div>
                    <button type="submit" class="btn btn-brand">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
// Memanggil footer
require_once 'includes/footer.php';
?>
