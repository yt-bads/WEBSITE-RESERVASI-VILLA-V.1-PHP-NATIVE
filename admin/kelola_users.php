<?php
// File: admin/kelola_users.php
require_once 'templates/header.php';

$errors = [];
$success_message = '';

// --- LOGIKA UNTUK PROSES FORM (CREATE, UPDATE, DELETE) ---

// Proses Tambah atau Edit User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['tambah_user']) || isset($_POST['edit_user']))) {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $no_telepon = trim($_POST['no_telepon']);
    $role = $_POST['role'];
    $password = $_POST['password'];

    // Validasi
    $allowed_roles = ['admin', 'customer'];
    if (empty($nama_lengkap) || empty($username) || empty($email) || empty($role)) {
        $errors[] = "Semua field kecuali password dan telepon wajib diisi.";
    }
    if (!in_array($role, $allowed_roles)) {
        $errors[] = "Role tidak valid.";
    }

    if (isset($_POST['tambah_user'])) {
        if (empty($password)) {
            $errors[] = "Password wajib diisi untuk pengguna baru.";
        }
    }

    // Cek duplikasi username/email saat tambah atau saat edit jika username/email berubah
    $id_user = isset($_POST['id_user']) ? intval($_POST['id_user']) : 0;
    $stmt_check = $koneksi->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
    $stmt_check->bind_param("ssi", $username, $email, $id_user);
    $stmt_check->execute();
    if ($stmt_check->get_result()->num_rows > 0) {
        $errors[] = "Username atau email sudah digunakan oleh pengguna lain.";
    }
    $stmt_check->close();


    if (empty($errors)) {
        if (isset($_POST['tambah_user'])) {
            // Query INSERT
            $stmt = $koneksi->prepare("INSERT INTO users (nama_lengkap, username, email, password, no_telepon, role) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nama_lengkap, $username, $email, $password, $no_telepon, $role);
            if ($stmt->execute()) {
                $success_message = "Pengguna baru berhasil ditambahkan!";
            } else {
                $errors[] = "Gagal menyimpan data pengguna.";
            }
        } elseif (isset($_POST['edit_user'])) {
            // Query UPDATE
            if (!empty($password)) {
                // Jika password diisi, update password
                $stmt = $koneksi->prepare("UPDATE users SET nama_lengkap=?, username=?, email=?, password=?, no_telepon=?, role=? WHERE id=?");
                $stmt->bind_param("ssssssi", $nama_lengkap, $username, $email, $password, $no_telepon, $role, $id_user);
            } else {
                // Jika password kosong, jangan update password
                $stmt = $koneksi->prepare("UPDATE users SET nama_lengkap=?, username=?, email=?, no_telepon=?, role=? WHERE id=?");
                $stmt->bind_param("sssssi", $nama_lengkap, $username, $email, $no_telepon, $role, $id_user);
            }

            if ($stmt->execute()) {
                $success_message = "Data pengguna berhasil diperbarui!";
            } else {
                $errors[] = "Gagal memperbarui data pengguna.";
            }
        }
        $stmt->close();
    }
}

// Proses Hapus User
if (isset($_GET['action']) && $_GET['action'] === 'hapus' && isset($_GET['id'])) {
    $id_user_hapus = intval($_GET['id']);
    
    // PENGAMAN: Jangan biarkan admin menghapus dirinya sendiri
    if ($id_user_hapus === $_SESSION['user_id']) {
        $errors[] = "Anda tidak dapat menghapus akun Anda sendiri.";
    } else {
        $stmt = $koneksi->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id_user_hapus);
        if ($stmt->execute()) {
            $success_message = "Pengguna berhasil dihapus.";
        } else {
            $errors[] = "Gagal menghapus pengguna. Mungkin pengguna ini memiliki data reservasi terkait.";
        }
        $stmt->close();
    }
}

$action = $_GET['action'] ?? 'lihat';
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Pengguna</h1>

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
        $data_user = null;
        if ($action === 'edit' && isset($_GET['id'])) {
            $id_user = intval($_GET['id']);
            $result = $koneksi->query("SELECT * FROM users WHERE id = $id_user");
            $data_user = $result->fetch_assoc();
        }
        ?>
        <!-- FORM TAMBAH/EDIT -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><?php echo $action === 'edit' ? 'Edit' : 'Tambah'; ?> Pengguna</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="kelola_users.php">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="id_user" value="<?php echo $data_user['id']; ?>">
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($data_user['nama_lengkap'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($data_user['username'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($data_user['email'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="no_telepon" class="form-label">No. Telepon</label>
                            <input type="tel" class="form-control" id="no_telepon" name="no_telepon" value="<?php echo htmlspecialchars($data_user['no_telepon'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                            <?php if ($action === 'edit'): ?>
                                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="customer" <?php echo (isset($data_user['role']) && $data_user['role'] == 'customer') ? 'selected' : ''; ?>>Customer</option>
                                <option value="admin" <?php echo (isset($data_user['role']) && $data_user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="<?php echo $action === 'edit' ? 'edit_user' : 'tambah_user'; ?>" class="btn btn-primary">Simpan</button>
                    <a href="kelola_users.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>

    <?php else: ?>
        <!-- TABEL DAFTAR PENGGUNA -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Pengguna</h6>
                <a href="?action=tambah" class="btn btn-primary btn-sm"><i class="bi bi-person-plus-fill me-2"></i>Tambah Pengguna</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $koneksi->query("SELECT * FROM users ORDER BY role, nama_lengkap");
                            if ($result->num_rows > 0):
                                while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['role'] == 'admin' ? 'bg-primary' : 'bg-info'; ?>">
                                        <?php echo ucfirst($row['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                    <?php if ($row['id'] !== $_SESSION['user_id']): // Tombol hapus tidak muncul untuk diri sendiri ?>
                                        <a href="?action=hapus&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Anda yakin ingin menghapus pengguna ini?');"><i class="bi bi-trash-fill"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php
                                endwhile;
                            endif;
                            ?>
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
