<?php
// File: register.php (Metode Sederhana)
require_once 'includes/koneksi.php';
require_once 'includes/header.php';

// Jika pengguna sudah login, arahkan ke halaman utama
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password']; // Password diambil sebagai teks biasa
    $konfirmasi_password = $_POST['konfirmasi_password'];
    $no_telepon = trim($_POST['no_telepon']);

    // Validasi
    if (empty($nama_lengkap)) $errors[] = "Nama lengkap wajib diisi.";
    if (empty($username)) $errors[] = "Username wajib diisi.";
    if (empty($email)) $errors[] = "Email wajib diisi.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Format email tidak valid.";
    if (empty($password)) $errors[] = "Password wajib diisi.";
    if (strlen($password) < 6) $errors[] = "Password minimal 6 karakter.";
    if ($password !== $konfirmasi_password) $errors[] = "Konfirmasi password tidak cocok.";

    // Cek duplikasi
    $stmt = $koneksi->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = "Username atau email sudah terdaftar.";
    }
    $stmt->close();

    // Jika tidak ada error
    if (empty($errors)) {
        // ---- PERUBAHAN UTAMA DI SINI ----
        // Tidak ada lagi hashing password
        // $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $koneksi->prepare("INSERT INTO users (nama_lengkap, username, email, password, no_telepon, role) VALUES (?, ?, ?, ?, ?, 'customer')");
        // Langsung bind variabel $password
        $stmt->bind_param("sssss", $nama_lengkap, $username, $email, $password, $no_telepon);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Pendaftaran berhasil! Silakan login.";
            header("Location: login.php");
            exit();
        } else {
            $errors[] = "Terjadi kesalahan. Gagal mendaftar.";
        }
        $stmt->close();
    }
}
?>

<style>
    .auth-container { min-height: 80vh; display: flex; align-items: center; justify-content: center; }
    .auth-card { width: 100%; max-width: 450px; padding: 2rem; background-color: var(--white); border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
</style>

<div class="auth-container">
    <div class="auth-card">
        <div class="text-center mb-4">
            <a class="navbar-brand font-logo fs-2" href="index.php" style="color: var(--primary-color);">Villa Bragi</a>
            <h3 class="mt-2">Buat Akun Baru</h3>
            <p class="text-muted">Daftar untuk mulai merencanakan liburan Anda.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p class="mb-0"><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="mb-3"><label for="nama_lengkap" class="form-label">Nama Lengkap</label><input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required></div>
            <div class="mb-3"><label for="username" class="form-label">Username</label><input type="text" class="form-control" id="username" name="username" required></div>
            <div class="mb-3"><label for="email" class="form-label">Alamat Email</label><input type="email" class="form-control" id="email" name="email" required></div>
            <div class="mb-3"><label for="no_telepon" class="form-label">Nomor Telepon</label><input type="tel" class="form-control" id="no_telepon" name="no_telepon"></div>
            <div class="mb-3"><label for="password" class="form-label">Password</label><input type="password" class="form-control" id="password" name="password" required></div>
            <div class="mb-3"><label for="konfirmasi_password" class="form-label">Konfirmasi Password</label><input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required></div>
            <button type="submit" class="btn btn-brand w-100">Daftar</button>
        </form>
        <p class="text-center mt-3">Sudah punya akun? <a href="login.php" style="color: var(--primary-color); text-decoration: none;">Login di sini</a></p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
