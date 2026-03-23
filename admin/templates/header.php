<?php
// File: admin/templates/header.php
require_once 'auth_admin.php';
require_once '../includes/koneksi.php';

$admin_id = $_SESSION['user_id'];
$admin_result = $koneksi->query("SELECT nama_lengkap FROM users WHERE id = $admin_id");
$admin_data = $admin_result->fetch_assoc();
$admin_name = $admin_data['nama_lengkap'];

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Villa Bragi</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap" rel="stylesheet">

    <!-- Custom Admin CSS -->
    <style>
        :root {
            --primary-color: #104558;
            --secondary-color: #FFAF20;
        }
        body { display: flex; background-color: #f8f9fa; }
        .font-logo { font-family: 'Cinzel Decorative', cursive; font-weight: 700; color: var(--secondary-color) !important; }
        .sidebar { width: 280px; background: var(--primary-color); min-height: 100vh; color: var(--white); flex-shrink: 0; }
        .sidebar .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .sidebar-header h3 { color: var(--white); }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 15px 20px; transition: all 0.2s; border-left: 3px solid transparent; display: flex; align-items: center; }
        .sidebar .nav-link:hover { background-color: rgba(255,255,255,0.05); border-left: 3px solid var(--secondary-color); }
        .sidebar .nav-link.active { background-color: var(--secondary-color); color: var(--primary-color); font-weight: 600; border-left: 3px solid var(--secondary-color); }
        .main-content { flex-grow: 1; padding: 20px; width: calc(100% - 280px); }
        .topbar { background-color: var(--white); padding: 10px 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
        @media print { .sidebar, .topbar, .filter-card, .btn-print { display: none !important; } .main-content { width: 100%; padding: 0; } }
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="sidebar-header">
            <h3 class="font-logo">Villa Bragi</h3>
            <h5 class="mb-0" style="color: white;"><i class="bi bi-feather"></i> Admin Panel</h5>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php"><i class="bi bi-grid-1x2-fill me-2"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'kelola_villa.php') ? 'active' : ''; ?>" href="kelola_villa.php"><i class="bi bi-house-door-fill me-2"></i> Kelola Villa</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'kelola_reservasi.php') ? 'active' : ''; ?>" href="kelola_reservasi.php"><i class="bi bi-calendar-check-fill me-2"></i> Kelola Reservasi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'kelola_users.php') ? 'active' : ''; ?>" href="kelola_users.php"><i class="bi bi-people-fill me-2"></i> Kelola Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'laporan.php') ? 'active' : ''; ?>" href="laporan.php"><i class="bi bi-file-earmark-bar-graph-fill me-2"></i> Laporan</a>
            </li>
            <li class="nav-item mt-auto">
                <a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
            </li>
        </ul>
    </nav>
    <main class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <a href="../index.php" class="btn btn-sm btn-outline-secondary">Lihat Situs</a>
            </div>
            <div class="dropdown">
                <a class="btn btn-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-2"></i>
                    <?php echo htmlspecialchars(explode(' ', $admin_name)[0]); ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="kelola_users.php?action=edit&id=<?php echo $admin_id; ?>">Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
