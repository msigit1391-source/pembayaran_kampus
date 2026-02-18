<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

// Koneksi
$conn = new mysqli("localhost", "root", "", "db_pembayaran_kampus");
$role = $_SESSION['role'];
$username = $_SESSION['username'];
$mhs_id = $_SESSION['mahasiswa_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        /* Agar layout penuh layar */
        body { min-height: 100vh; overflow-x: hidden; }
        .main-content { width: 100%; padding: 20px; background-color: #f8f9fa; }
    </style>
</head>
<body>

<div class="d-flex">

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
            <h2>Dashboard</h2>
            <span class="text-muted">Selamat Datang, <?= ucfirst($username) ?></span>
        </div>

       
        <div class="container">

    <?php if ($role == 'admin') : ?>
        <?php
            // Query Statistik Admin
            $total_uang = $conn->query("SELECT SUM(total_bayar) as total FROM transaksi")->fetch_assoc()['total'];
            $total_trx = $conn->query("SELECT COUNT(*) as total FROM transaksi")->fetch_assoc()['total'];
            $mhs_nunggak = $conn->query("SELECT COUNT(DISTINCT t.mahasiswa_id) as total FROM transaksi_detail td JOIN transaksi t ON td.transaksi_id = t.id WHERE td.status_pembayaran = 'Cicilan'")->fetch_assoc()['total'];
        ?>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Pemasukan</h5>
                        <h2>Rp <?= number_format($total_uang, 0, ',', '.') ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Mahasiswa Menunggak</h5>
                        <h2><?= $mhs_nunggak ?> Orang</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Transaksi</h5>
                        <h2><?= $total_trx ?> kali</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <a href="input_pembayaran.php" class="btn btn-primary w-100 btn-lg py-4">
                    + Input Pembayaran Baru
                </a>
            </div>
            <div class="col-md-6">
                <a href="view_pembayaran.php" class="btn btn-outline-primary w-100 btn-lg py-4">
                    Lihat Semua Riwayat
                </a>
            </div>
        </div>

    <?php else : ?>
        <?php
            // Query Statistik Mahasiswa Pribadi
            // 1. Total yang sudah dibayar dia
            $sql_my_total = "SELECT SUM(td.nominal) as total 
                             FROM transaksi_detail td 
                             JOIN transaksi t ON td.transaksi_id = t.id 
                             WHERE t.mahasiswa_id = '$mhs_id'";
            $my_paid = $conn->query($sql_my_total)->fetch_assoc()['total'];

            // 2. Total sisa tagihan dia
            $sql_my_debt = "SELECT SUM(td.sisa_tagihan) as total 
                            FROM transaksi_detail td 
                            JOIN transaksi t ON td.transaksi_id = t.id 
                            WHERE t.mahasiswa_id = '$mhs_id'";
            $my_debt = $conn->query($sql_my_debt)->fetch_assoc()['total'];
        ?>
        
        <div class="alert alert-info">
            Selamat datang di Portal Keuangan Mahasiswa. Berikut adalah ringkasan pembayaran Anda.
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-success mb-3">
                    <div class="card-header bg-success text-white">Sudah Dibayarkan</div>
                    <div class="card-body">
                        <h2 class="text-success">Rp <?= number_format($my_paid, 0, ',', '.') ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-danger mb-3">
                    <div class="card-header bg-danger text-white">Sisa Tagihan / Tunggakan</div>
                    <div class="card-body">
                        <h2 class="text-danger">Rp <?= number_format($my_debt, 0, ',', '.') ?></h2>
                        <?php if($my_debt > 0): ?>
                            <small class="text-muted">Segera hubungi admin untuk pelunasan.</small>
                        <?php else: ?>
                            <small class="text-success">Terima kasih, pembayaran Anda lunas.</small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <h4 class="mb-3">Riwayat Transaksi Saya</h4>
        
        <a href="view_pembayaran.php" class="btn btn-primary">Lihat Detail Riwayat Pembayaran</a>

    <?php endif; ?>

</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body class="bg-light">




</body>
</html>

