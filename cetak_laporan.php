<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$conn = new mysqli("localhost", "root", "", "db_pembayaran_kampus");

// Ambil Periode Tanggal
$tgl_awal  = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

// Query Data
$sql = "SELECT t.*, m.nama_lengkap, m.nim, m.jurusan 
        FROM transaksi t 
        JOIN mahasiswa m ON t.mahasiswa_id = m.id 
        WHERE t.tgl_bayar BETWEEN '$tgl_awal' AND '$tgl_akhir'
        ORDER BY t.tgl_bayar ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan Pembayaran</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; }
        .header { width: 100%; margin-bottom: 20px; }
        .header-left { float: left; width: 60%; }
        .header-right { float: right; width: 40%; text-align: right; }
        .company-name { font-size: 16px; font-weight: bold; margin-bottom: 5px; }
        .report-title { font-size: 14px; font-weight: bold; margin-bottom: 5px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { border-top: 2px solid #000; border-bottom: 1px solid #000; padding: 5px; text-align: left; }
        td { border-bottom: 1px solid #ddd; padding: 5px; vertical-align: top; }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row td { border-top: 2px solid #000; font-weight: bold; padding-top: 10px; }
        
        /* Utility agar tampilan layar sama dengan hasil print */
        @media print {
            @page { margin: 1cm; size: A4 landscape; }
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px; border-bottom: 1px solid #ccc; padding: 10px;">
        <a href="view_pembayaran.php" style="text-decoration: none; background: #ddd; padding: 5px 10px; border-radius: 3px; color: #000;">&laquo; Kembali</a>
        <span style="margin-left: 10px; color: #666;">Halaman ini akan otomatis membuka dialog print.</span>
    </div>

    <div class="header">
        <div class="header-left">
            <div style="display: flex; align-items: center;">
                <div style="width: 50px; height: 50px; background: #eee; margin-right: 15px; display: flex; align-items: center; justify-content: center; border: 1px solid #ccc;">
                    LOGO
                </div>
                <div>
                    <div class="report-title">Laporan Pembayaran Mahasiswa</div>
                    <div class="company-name">UNIVERSITAS CONTOH</div>
                    <div>Jl. Pendidikan No. 123, Jakarta Selatan</div>
                    <div>Telp: 021-12345678</div>
                </div>
            </div>
        </div>
        <div class="header-right">
            <strong>Periode : <?= date('d-m-Y', strtotime($tgl_awal)) ?> s/d <?= date('d-m-Y', strtotime($tgl_akhir)) ?></strong>
        </div>
        <div style="clear: both;"></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No Referensi</th>
                <th>Tanggal</th>
                <th>Mahasiswa (NIM)</th>
                <th>Jurusan</th>
                <th>Keterangan</th>
                <th class="text-right">Jumlah Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grand_total = 0;
            if ($result->num_rows > 0):
                while($row = $result->fetch_assoc()): 
                    $grand_total += $row['total_bayar'];
            ?>
            <tr>
                <td><?= $row['no_referensi'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                <td>
                    <strong><?= $row['nama_lengkap'] ?></strong><br>
                    <small><?= $row['nim'] ?></small>
                </td>
                <td><?= $row['jurusan'] ?></td>
                <td>Pembayaran Semester</td> <td class="text-right"><?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="6" class="text-center">Tidak ada data pada periode ini.</td></tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-right">Total Periode Ini :</td>
                <td class="text-right"><?= number_format($grand_total, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>

</body>
</html>