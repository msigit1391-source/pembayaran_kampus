<?php
// Cek halaman yang sedang aktif untuk memberi warna pada menu
$page = basename($_SERVER['PHP_SELF']); 
$role = $_SESSION['role'] ?? ''; // Ambil role user
?>

<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 280px; min-height: 100vh;">
    <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="bi bi-bank2 fs-4 me-2"></i>
        <span class="fs-4 fw-bold">SI Keuangan</span>
    </a>
    <hr>
    
    <ul class="nav nav-pills flex-column mb-auto">
        
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link text-white <?php echo ($page == 'dashboard.php') ? 'active bg-primary' : ''; ?>" aria-current="page">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>

        <?php if($role == 'admin'): ?>
            <li>
                <a href="input_pembayaran.php" class="nav-link text-white <?php echo ($page == 'input_pembayaran.php') ? 'active bg-primary' : ''; ?>">
                    <i class="bi bi-input-cursor-text me-2"></i>
                    Input Pembayaran
                </a>
            </li>
            <li>
                <a href="view_pembayaran.php" class="nav-link text-white <?php echo ($page == 'view_pembayaran.php') ? 'active bg-primary' : ''; ?>">
                    <i class="bi bi-table me-2"></i>
                    Data Transaksi
                </a>
            </li>
            <li>
                <a href="mahasiswa.php" class="nav-link text-white <?php echo ($page == 'mahasiswa.php') ? 'active bg-primary' : ''; ?>">
            <i class="bi bi-people me-2"></i>
        Data Mahasiswa
    </a>
</li>
        <?php endif; ?>

        <?php if($role == 'mahasiswa'): ?>
            <li>
                <a href="view_pembayaran.php" class="nav-link text-white <?php echo ($page == 'view_pembayaran.php') ? 'active bg-primary' : ''; ?>">
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Saya
                </a>
            </li>
        <?php endif; ?>
    </ul>
    
    <hr>
    
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['username']; ?>&background=random" alt="" width="32" height="32" class="rounded-circle me-2">
            <strong><?php echo ucfirst($_SESSION['username']); ?></strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Sign out</a></li>
        </ul>
    </div>
</div>