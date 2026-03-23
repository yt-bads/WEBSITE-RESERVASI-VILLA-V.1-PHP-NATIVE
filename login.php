<?php
// File: login.php (Metode Sederhana)
require_once 'includes/koneksi.php';
require_once 'includes/header.php';

// Jika pengguna sudah login, arahkan sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $errors[] = "Username dan password wajib diisi.";
    } else {
        $stmt = $koneksi->prepare("SELECT id, password, role, nama_lengkap FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $db_password, $role, $nama_lengkap);
            $stmt->fetch();

            if ($password === $db_password) {
                // Password cocok, buat session
                $_SESSION['user_id'] = $id;
                $_SESSION['user_role'] = $role;
                $_SESSION['username'] = $username;
                
                // PENAMBAHAN DI SINI: Atur notifikasi untuk ditampilkan di halaman berikutnya
                $nama_sapaan = explode(' ', $nama_lengkap)[0];
                $_SESSION['show_alert'] = [
                    'type' => 'success',
                    'message' => 'Login Berhasil!',
                    'text' => 'Selamat datang kembali, ' . htmlspecialchars($nama_sapaan) . '.'
                ];

                // Arahkan berdasarkan role
                if ($role == 'admin') {
                    header("Location: admin/index.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $errors[] = "Username atau password salah.";
            }
        } else {
            $errors[] = "Username atau password salah.";
        }
        $stmt->close();
    }
}
?>

<style>
    .auth-container { min-height: 80vh; display: flex; align-items: center; justify-content: center; }
    .auth-card { width: 100%; max-width: 400px; padding: 2rem; background-color: var(--white); border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
</style>

<div class="auth-container">
    <div class="auth-card">
        <div class="text-center mb-4">
            <a class="navbar-brand font-logo fs-2" href="index.php" style="color: var(--primary-color);">Villa Bragi</a>
            <h3 class="mt-2">Selamat Datang Kembali</h3>
            <p class="text-muted">Login untuk melanjutkan.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?><p class="mb-0"><?php echo $error; ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success_message']; ?></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username atau Email</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-brand w-100">Login</button>
        </form>
        <p class="text-center mt-3">
            Belum punya akun? <a href="register.php" style="color: var(--primary-color); text-decoration: none;">Daftar di sini</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
