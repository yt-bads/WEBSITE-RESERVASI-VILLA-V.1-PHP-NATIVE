<?php
// File: includes/footer.php
?>

<!-- Footer -->
<footer class="footer">
    <div class="container text-center">
        <p><i>PT Villa Bragi Sejahtera</i></p>
        <p>&copy; <?php echo date('Y'); ?> 
            <a href="#" style="margin-right: 0.5rem; margin-left: 0.6rem;">Villa Bragi</a>
            <a href="#"> | </a>
            <a href="#" class="btn btn-link" style="margin-right: -1rem;">Beranda</a>
            <a href="#" style="margin-left: 0.6rem;"> | </a>
            <a href="villa.php" class="btn btn-link" style="margin-right: -1rem;">Villa</a>
            <a href="#" style="margin-left: 0.6rem;"> | </a>
            <a href="#tentang" class="btn btn-link" style="margin-right: -1rem;">Tentang</a>
            <a href="#" style="margin-left: 0.6rem;"> | </a>
            <a href="#kontak" class="btn btn-link" style="margin-right: -1rem;">Kontak</a>
        </p>
        <!-- <p>Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> untuk liburan impian Anda.</p> -->
    </div>
</footer>

<!-- Bootstrap JS Bundle (termasuk Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Kustom JS (jika diperlukan nanti) -->
<script src="assets/js/script.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Cek notifikasi dari PHP Session (untuk login, register, dll)
        <?php
        if (isset($_SESSION['show_alert'])) {
            $alert = $_SESSION['show_alert'];
            echo "Swal.fire({
                icon: '" . htmlspecialchars($alert['type']) . "',
                title: '" . htmlspecialchars($alert['message']) . "',
                text: '" . htmlspecialchars($alert['text'] ?? '') . "',
                timer: 2500,
                showConfirmButton: false
            });";
            // Hapus session setelah ditampilkan
            unset($_SESSION['show_alert']);
        }
        ?>

        // Cek notifikasi dari URL Parameter (untuk logout)
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('logout_success')) {
            Swal.fire({
                icon: 'success',
                title: 'Logout Berhasil!',
                text: 'Anda telah berhasil keluar.',
                timer: 2500,
                showConfirmButton: false
            });
            // Hapus parameter dari URL agar tidak muncul lagi saat refresh
            history.replaceState(null, '', window.location.pathname);
        }
    });
</script>
</body>

</html>