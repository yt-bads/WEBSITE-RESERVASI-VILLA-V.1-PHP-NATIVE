<?php
// File: reservasi.php
// Halaman untuk proses reservasi villa
require_once 'includes/header.php';

// Proteksi halaman: hanya user yang sudah login yang bisa akses
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Anda harus login terlebih dahulu untuk melakukan reservasi.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success_message = '';

// Direktori untuk menyimpan bukti pembayaran
$upload_dir = 'uploads/bukti_pembayaran/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Ambil semua villa untuk dropdown
$villas = $koneksi->query("SELECT id, nama_villa, harga_per_malam, kapasitas FROM villa ORDER BY nama_villa ASC");

// Cek apakah ada villa_id dari GET request (dari tombol 'Pesan Sekarang')
$selected_villa_id = isset($_GET['villa_id']) ? intval($_GET['villa_id']) : (isset($_POST['villa_id']) ? intval($_POST['villa_id']) : '');

// Proses form saat disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $villa_id = intval($_POST['villa_id']);
    $checkin_date = $_POST['checkin_date'];
    $checkout_date = $_POST['checkout_date'];
    $jumlah_tamu = intval($_POST['jumlah_tamu']);
    $nama_bukti = null;

    // Validasi
    if (empty($villa_id)) $errors[] = "Silakan pilih villa.";
    if (empty($checkin_date)) $errors[] = "Tanggal check-in wajib diisi.";
    if (empty($checkout_date)) $errors[] = "Tanggal check-out wajib diisi.";
    if (empty($jumlah_tamu)) $errors[] = "Jumlah tamu wajib diisi.";
    if (!isset($_FILES['bukti_pembayaran']) || $_FILES['bukti_pembayaran']['error'] != 0) {
        $errors[] = "Anda wajib mengupload bukti pembayaran.";
    }

    // Validasi file upload
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] == 0) {
        $file = $_FILES['bukti_pembayaran'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($file['type'], $allowed_types)) {
            $nama_bukti = time() . '_' . basename($file['name']);
            $target_path = $upload_dir . $nama_bukti;
            if (!move_uploaded_file($file['tmp_name'], $target_path)) {
                $errors[] = "Gagal mengupload bukti pembayaran.";
                $nama_bukti = null;
            }
        } else {
            $errors[] = "Format file bukti pembayaran tidak valid (hanya JPG, PNG, GIF).";
        }
    }

    if (empty($errors)) {
        $date1 = new DateTime($checkin_date);
        $date2 = new DateTime($checkout_date);
        
        if ($date1 >= $date2) {
            $errors[] = "Tanggal check-out harus setelah tanggal check-in.";
        } else {
            $stmt = $koneksi->prepare("SELECT harga_per_malam, kapasitas FROM villa WHERE id = ?");
            $stmt->bind_param("i", $villa_id);
            $stmt->execute();
            $villa_data = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($jumlah_tamu > $villa_data['kapasitas']) {
                $errors[] = "Jumlah tamu melebihi kapasitas villa (" . $villa_data['kapasitas'] . " orang).";
            } else {
                $interval = $date1->diff($date2);
                $jumlah_malam = $interval->days;
                $total_harga = $jumlah_malam * $villa_data['harga_per_malam'];

                // Simpan ke database
                $stmt_insert = $koneksi->prepare("INSERT INTO reservasi (id_user, id_villa, tanggal_checkin, tanggal_checkout, jumlah_tamu, total_harga, status_reservasi, bukti_pembayaran) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)");
                $stmt_insert->bind_param("iissids", $user_id, $villa_id, $checkin_date, $checkout_date, $jumlah_tamu, $total_harga, $nama_bukti);

                if ($stmt_insert->execute()) {
                    $_SESSION['success_message_profile'] = "Reservasi Anda berhasil dibuat dan sedang menunggu konfirmasi.";
                    header("Location: profil.php");
                    exit();
                } else {
                    $errors[] = "Terjadi kesalahan saat memproses reservasi Anda. Silakan coba lagi.";
                }
                $stmt_insert->close();
            }
        }
    }
}
?>

<style>
    .form-reservasi-card { background-color: var(--white); padding: 2.5rem; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
    .payment-info { background-color: #e9f5ff; border-left: 5px solid #0d6efd; padding: 1.5rem; border-radius: 8px; }
    .total-price-display { background-color: #f8f9fa; padding: 1.5rem; border-radius: 8px; border: 1px solid #dee2e6; }
</style>

<div class="container section-padding">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="form-reservasi-card">
                <div class="text-center mb-5">
                    <h2 class="section-title">Formulir Reservasi</h2>
                    <p>Lengkapi data di bawah ini untuk memesan tempat Anda.</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?><p class="mb-0"><?php echo $error; ?></p><?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form action="reservasi.php" method="POST" id="formReservasi" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="villa_id" class="form-label fw-bold">Pilih Villa</label>
                        <select class="form-select form-select-lg" id="villa_id" name="villa_id" <?php echo !empty($selected_villa_id) ? 'disabled' : 'required'; ?>>
                            <option value="">-- Pilih Villa --</option>
                            <?php mysqli_data_seek($villas, 0); while($villa = $villas->fetch_assoc()): ?>
                                <option 
                                    value="<?php echo $villa['id']; ?>" 
                                    data-kapasitas="<?php echo $villa['kapasitas']; ?>"
                                    data-harga="<?php echo $villa['harga_per_malam']; ?>"
                                    <?php echo ($villa['id'] == $selected_villa_id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($villa['nama_villa']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <?php if(!empty($selected_villa_id)): ?>
                            <input type="hidden" name="villa_id" value="<?php echo $selected_villa_id; ?>" />
                        <?php endif; ?>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6"><label for="checkin_date" class="form-label fw-bold">Tanggal Check-in</label><input type="date" class="form-control form-control-lg" id="checkin_date" name="checkin_date" required min="<?php echo date('Y-m-d'); ?>"></div>
                        <div class="col-md-6"><label for="checkout_date" class="form-label fw-bold">Tanggal Check-out</label><input type="date" class="form-control form-control-lg" id="checkout_date" name="checkout_date" required></div>
                    </div>

                    <div class="mb-4">
                        <label for="jumlah_tamu" class="form-label fw-bold">Jumlah Tamu</label>
                        <input type="number" class="form-control form-control-lg" id="jumlah_tamu" name="jumlah_tamu" min="1" required placeholder="Contoh: 4">
                        <div id="kapasitas-warning" class="form-text text-danger d-none"></div>
                    </div>

                    <div class="d-grid mb-4">
                         <button type="button" id="calculateBtn" class="btn btn-outline-primary">Hitung Total Biaya</button>
                    </div>

                    <div id="price-display" class="total-price-display mb-4 d-none">
                        <h5 class="fw-bold">Rincian Biaya</h5>
                        <div id="price-details"></div>
                    </div>
                    
                    <hr class="my-4">

                    <div id="payment-section" class="d-none">
                        <div class="payment-info mb-4">
                            <h5 class="fw-bold">Informasi Pembayaran</h5>
                            <p class="mb-1">Silakan lakukan pembayaran ke nomor rekening di bawah ini dan unggah bukti transfer Anda.</p>
                            <p class="fs-4 fw-bold mb-0 text-primary">BCA: 123-456-7890</p>
                            <p>a.n. PT Villa Bragi Sejahtera</p>
                            <h5 class="fw-bold">Resepsionis</h5>
                            <p>Whatsapp : +62 812-3456-7890</p>
                        </div>

                        <div class="mb-4">
                            <label for="bukti_pembayaran" class="form-label fw-bold">Upload Bukti Pembayaran</label>
                            <input class="form-control form-control-lg" type="file" id="bukti_pembayaran" name="bukti_pembayaran" required>
                            <div class="form-text">Format file yang diterima: JPG, PNG, GIF.</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" id="submitBtn" class="btn btn-brand btn-lg">Kirim Permintaan Reservasi</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkinInput = document.getElementById('checkin_date');
    const checkoutInput = document.getElementById('checkout_date');
    const villaSelect = document.getElementById('villa_id');
    const tamuInput = document.getElementById('jumlah_tamu');
    const kapasitasWarning = document.getElementById('kapasitas-warning');
    const submitBtn = document.getElementById('submitBtn');
    const calculateBtn = document.getElementById('calculateBtn');
    const priceDisplay = document.getElementById('price-display');
    const priceDetails = document.getElementById('price-details');
    const paymentSection = document.getElementById('payment-section');

    checkinInput.addEventListener('change', function() {
        const checkinDate = new Date(this.value);
        checkinDate.setDate(checkinDate.getDate() + 1);
        const nextDay = checkinDate.toISOString().split('T')[0];
        checkoutInput.min = nextDay;
        if (checkoutInput.value && new Date(checkoutInput.value) <= new Date(this.value)) {
            checkoutInput.value = '';
        }
    });

    function validateKapasitas() {
        const selectedOption = villaSelect.options[villaSelect.selectedIndex];
        if (!selectedOption || !selectedOption.dataset.kapasitas) {
            kapasitasWarning.classList.add('d-none');
            calculateBtn.disabled = false;
            return;
        }
        const kapasitas = parseInt(selectedOption.dataset.kapasitas);
        const jumlahTamu = parseInt(tamuInput.value);

        if (jumlahTamu > kapasitas) {
            kapasitasWarning.textContent = 'Jumlah tamu melebihi kapasitas villa (' + kapasitas + ' orang).';
            kapasitasWarning.classList.remove('d-none');
            calculateBtn.disabled = true;
        } else {
            kapasitasWarning.classList.add('d-none');
            calculateBtn.disabled = false;
        }
    }
    
    villaSelect.addEventListener('change', validateKapasitas);
    tamuInput.addEventListener('input', validateKapasitas);
    
    calculateBtn.addEventListener('click', function() {
        const selectedOption = villaSelect.options[villaSelect.selectedIndex];
        const checkin = checkinInput.value;
        const checkout = checkoutInput.value;

        if (!selectedOption.value || !checkin || !checkout) {
            alert('Silakan pilih villa, tanggal check-in, dan tanggal check-out terlebih dahulu.');
            return;
        }

        const hargaPerMalam = parseFloat(selectedOption.dataset.harga);
        const date1 = new Date(checkin);
        const date2 = new Date(checkout);
        const timeDiff = date2.getTime() - date1.getTime();
        const jumlahMalam = Math.ceil(timeDiff / (1000 * 3600 * 24));

        if (jumlahMalam <= 0) {
            alert('Tanggal check-out harus setelah tanggal check-in.');
            return;
        }

        const totalHarga = hargaPerMalam * jumlahMalam;

        const formatter = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        });

        priceDetails.innerHTML = `
            <p class="mb-1">Harga per Malam: ${formatter.format(hargaPerMalam)}</p>
            <p class="mb-1">Jumlah Malam: ${jumlahMalam}</p>
            <hr>
            <p class="fs-4 fw-bold mb-0">Total Biaya: ${formatter.format(totalHarga)}</p>
        `;
        priceDisplay.classList.remove('d-none');
        paymentSection.classList.remove('d-none');
        calculateBtn.classList.add('d-none'); // Sembunyikan tombol hitung setelah diklik
    });

    if (villaSelect.value) {
        validateKapasitas();
    }
});
</script>

<?php
require_once 'includes/footer.php';
?>
