<?php
require_once 'includes/header.php';
?>
<!-- ... kode header halaman ... -->
<section id="villa-list" class="section-padding">
    <div class="container">
        <div class="row g-4">
            <?php
            $query_villa = "SELECT * FROM villa ORDER BY nama_villa ASC";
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
<?php
require_once 'includes/footer.php';
?>
