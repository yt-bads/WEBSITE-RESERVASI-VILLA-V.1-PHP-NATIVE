<?php
// File: admin/templates/footer.php
?>
    </main> <!-- End Main Content -->
    
    <!-- JQuery (diperlukan oleh DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- Skrip Inisialisasi -->
    <script>
    $(document).ready(function() {
        // Terapkan DataTables ke tabel dengan ID 'dataTable'
        $('#dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json" // Menggunakan bahasa Indonesia
            }
        });

        // Logika untuk menampilkan notifikasi pop-up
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
    });
    </script>
</body>
</html>
