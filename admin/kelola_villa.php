<?php
// File: admin/kelola_villa.php
require_once 'templates/header.php';

// --- LOGIKA UNTUK PROSES FORM (CREATE, UPDATE, DELETE) ---

// PERBAIKAN DI SINI: Menggunakan path absolut server untuk direktori upload
// Ini lebih andal daripada path relatif '../'
$upload_dir_relative = '../uploads/'; // Untuk preview gambar
$upload_dir_absolute = $_SERVER['DOCUMENT_ROOT'] . '/villa_bragi/uploads/'; // Untuk proses upload file

if (!is_dir($upload_dir_absolute)) {
    mkdir($upload_dir_absolute, 0777, true); // Gunakan 0777 untuk memastikan izin tulis
}

$errors = [];
$success_message = '';

// Proses Tambah atau Edit Villa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['tambah_villa']) || isset($_POST['edit_villa']))) {
    $nama_villa = trim($_POST['nama_villa']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga_per_malam = filter_var($_POST['harga_per_malam'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $kapasitas = intval($_POST['kapasitas']);
    $fasilitas = trim($_POST['fasilitas']);
    $lokasi = trim($_POST['lokasi']);
    $gambar_lama = $_POST['gambar_lama'] ?? '';
    $gambar_nama = $gambar_lama;

    // Validasi dasar
    if (empty($nama_villa)) $errors[] = "Nama villa wajib diisi.";
    if (empty($harga_per_malam)) $errors[] = "Harga wajib diisi.";
    if (empty($kapasitas)) $errors[] = "Kapasitas wajib diisi.";

    // Proses upload gambar jika ada file baru
    if (isset($_FILES['gambar_utama']) && $_FILES['gambar_utama']['error'] == 0) {
        $file = $_FILES['gambar_utama'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($file['type'], $allowed_types)) {
            // Buat nama file unik untuk menghindari tumpang tindih
            $gambar_nama = time() . '_' . basename($file['name']);
            // PERBAIKAN DI SINI: Gunakan path absolut untuk target upload
            $target_path = $upload_dir_absolute . $gambar_nama;
            if (!move_uploaded_file($file['tmp_name'], $target_path)) {
                $errors[] = "Gagal mengupload gambar. Pastikan folder 'uploads' memiliki izin tulis (writable).";
            }
        } else {
            $errors[] = "Format file gambar tidak valid (hanya JPG, PNG, GIF, WebP).";
        }
    }

    if (empty($errors)) {
        if (isset($_POST['tambah_villa'])) {
            // Query INSERT
            $stmt = $koneksi->prepare("INSERT INTO villa (nama_villa, deskripsi, harga_per_malam, kapasitas, fasilitas, lokasi, gambar_utama) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdisss", $nama_villa, $deskripsi, $harga_per_malam, $kapasitas, $fasilitas, $lokasi, $gambar_nama);
            if ($stmt->execute()) {
                $success_message = "Villa baru berhasil ditambahkan!";
            } else {
                $errors[] = "Gagal menyimpan data ke database.";
            }
        } elseif (isset($_POST['edit_villa'])) {
            // Query UPDATE
            $id_villa = intval($_POST['id_villa']);
            $stmt = $koneksi->prepare("UPDATE villa SET nama_villa=?, deskripsi=?, harga_per_malam=?, kapasitas=?, fasilitas=?, lokasi=?, gambar_utama=? WHERE id=?");
            $stmt->bind_param("ssdisssi", $nama_villa, $deskripsi, $harga_per_malam, $kapasitas, $fasilitas, $lokasi, $gambar_nama, $id_villa);
            if ($stmt->execute()) {
                $success_message = "Data villa berhasil diperbarui!";
            } else {
                $errors[] = "Gagal memperbarui data.";
            }
        }
    }
}

// Proses Hapus Villa
if (isset($_GET['action']) && $_GET['action'] === 'hapus' && isset($_GET['id'])) {
    $id_villa = intval($_GET['id']);
    // Hapus juga file gambarnya
    $img_result = $koneksi->query("SELECT gambar_utama FROM villa WHERE id = $id_villa");
    if ($img_result->num_rows > 0) {
        $img_file = $img_result->fetch_assoc()['gambar_utama'];
        // PERBAIKAN DI SINI: Gunakan path absolut untuk menghapus file
        if (file_exists($upload_dir_absolute . $img_file)) {
            unlink($upload_dir_absolute . $img_file);
        }
    }
    
    $stmt = $koneksi->prepare("DELETE FROM villa WHERE id = ?");
    $stmt->bind_param("i", $id_villa);
    if ($stmt->execute()) {
        $success_message = "Villa berhasil dihapus.";
    } else {
        $errors[] = "Gagal menghapus villa.";
    }
}


// Ambil action dari URL, defaultnya adalah 'lihat'
$action = $_GET['action'] ?? 'lihat';

// --- TAMPILAN BERDASARKAN ACTION ---
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Villa</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?><p class="mb-0"><?php echo $error; ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if ($action === 'tambah' || $action === 'edit'): ?>
        <?php
        // Logika untuk form edit: ambil data villa yang ada
        $data_villa = null;
        if ($action === 'edit' && isset($_GET['id'])) {
            $id_villa = intval($_GET['id']);
            $result = $koneksi->query("SELECT * FROM villa WHERE id = $id_villa");
            $data_villa = $result->fetch_assoc();
        }
        ?>
        <!-- FORM TAMBAH/EDIT -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><?php echo $action === 'edit' ? 'Edit' : 'Tambah'; ?> Villa</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="kelola_villa.php" enctype="multipart/form-data">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="id_villa" value="<?php echo $data_villa['id']; ?>">
                        <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($data_villa['gambar_utama']); ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="nama_villa" class="form-label">Nama Villa</label>
                        <input type="text" class="form-control" id="nama_villa" name="nama_villa" value="<?php echo htmlspecialchars($data_villa['nama_villa'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?php echo htmlspecialchars($data_villa['deskripsi'] ?? ''); ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga_per_malam" class="form-label">Harga per Malam (Rp)</label>
                            <input type="number" class="form-control" id="harga_per_malam" name="harga_per_malam" value="<?php echo htmlspecialchars($data_villa['harga_per_malam'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="kapasitas" class="form-label">Kapasitas (Orang)</label>
                            <input type="number" class="form-control" id="kapasitas" name="kapasitas" value="<?php echo htmlspecialchars($data_villa['kapasitas'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="fasilitas" class="form-label">Fasilitas (pisahkan dengan koma)</label>
                        <input type="text" class="form-control" id="fasilitas" name="fasilitas" value="<?php echo htmlspecialchars($data_villa['fasilitas'] ?? ''); ?>" placeholder="Contoh: WiFi, Kolam Renang, Dapur">
                    </div>
                    <div class="mb-3">
                        <label for="lokasi" class="form-label">Lokasi</label>
                        <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($data_villa['lokasi'] ?? ''); ?>" placeholder="Contoh: Cipocok, Kota Serang">
                    </div>
                    <div class="mb-3">
                        <label for="gambar_utama" class="form-label">Gambar Utama</label>
                        <input class="form-control" type="file" id="gambar_utama" name="gambar_utama">
                        <?php if ($action === 'edit' && !empty($data_villa['gambar_utama'])): ?>
                            <small class="d-block mt-2">Gambar saat ini: 
                                <!-- PERBAIKAN DI SINI: Gunakan path relatif untuk preview -->
                                <img src="<?php echo $upload_dir_relative . htmlspecialchars($data_villa['gambar_utama']); ?>" alt="Gambar Villa" style="width: 100px; height: auto;">
                            </small>
                            <small>Kosongkan jika tidak ingin mengubah gambar.</small>
                        <?php endif; ?>
                    </div>
                    <button type="submit" name="<?php echo $action === 'edit' ? 'edit_villa' : 'tambah_villa'; ?>" class="btn btn-primary">Simpan Data</button>
                    <a href="kelola_villa.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>

    <?php else: ?>
        <!-- TABEL DAFTAR VILLA -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Villa</h6>
                <a href="?action=tambah" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-2"></i>Tambah Villa Baru</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Villa</th>
                                <th>Lokasi</th>
                                <th>Harga/Malam</th>
                                <th>Kapasitas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $koneksi->query("SELECT * FROM villa ORDER BY id DESC");
                            $no = 1;
                            if ($result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_villa']); ?></td>
                                <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                <td>Rp <?php echo number_format($row['harga_per_malam'], 0, ',', '.'); ?></td>
                                <td><?php echo htmlspecialchars($row['kapasitas']); ?> orang</td>
                                <td>
                                    <a href="?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                    <a href="?action=hapus&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Anda yakin ingin menghapus villa ini?');"><i class="bi bi-trash-fill"></i></a>
                                </td>
                            </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data villa.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'templates/footer.php';
?>
