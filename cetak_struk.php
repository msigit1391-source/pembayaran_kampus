<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$conn = new mysqli("localhost", "root", "", "db_pembayaran_kampus");
$id_trx = $_GET['id'];

// Ambil Header Transaksi
$sql = "SELECT t.*, m.nama_lengkap, m.nim, m.jurusan 
        FROM transaksi t JOIN mahasiswa m ON t.mahasiswa_id = m.id 
        WHERE t.id = '$id_trx'";
$trx = $conn->query($sql)->fetch_assoc();

// Ambil Detail Item
$sql_detail = "SELECT td.*, k.nama_pembayaran 
               FROM transaksi_detail td 
               JOIN kategori_pembayaran k ON td.kategori_id = k.id 
               WHERE td.transaksi_id = '$id_trx'";
$details = $conn->query($sql_detail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Bukti Pembayaran - <?= $trx['no_referensi'] ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 13px; max-width: 80mm; margin: 0 auto; } /* Format Struk Kasir */
        .header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
        .meta { margin-bottom: 10px; }
        .table-struk { width: 100%; border-collapse: collapse; }
        .table-struk td { padding: 3px 0; }
        .text-right { text-align: right; }
        .border-top { border-top: 1px dashed #000; }
        .footer { text-align: center; margin-top: 20px; font-size: 11px; }
        
        @media print {
            .no-print { display: none; }
            @page { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px;">
        <a href="view_pembayaran.php">&laquo; Kembali</a>
    </div>

    <div class="header">
        <strong>UNIVERSITAS CONTOH</strong><br>
        Jl. Pendidikan No. 123<br>
        BUKTI PEMBAYARAN
    </div>

    <div class="meta">
        No Ref : <?= $trx['no_referensi'] ?><br>
        Tgl    : <?= date('d/m/Y H:i', strtotime($trx['created_at'])) ?><br>
        ----------------------------------------<br>
        NIM    : <?= $trx['nim'] ?><br>
        Nama   : <?= $trx['nama_lengkap'] ?><br>
        Prodi  : <?= $trx['jurusan'] ?><br>
        ----------------------------------------
    </div>

    <table class="table-struk">
        <?php while($item = $details->fetch_assoc()): ?>
        <tr>
            <td colspan="2"><?= $item['nama_pembayaran'] ?> <small>(<?= $item['status_pembayaran'] ?>)</small></td>
        </tr>
        <tr>
            <td>&nbsp;&nbsp;Cicilan ke-<?= $item['cicilan_ke'] ?></td>
            <td class="text-right"><?= number_format($item['nominal'], 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
        
        <tr><td colspan="2" class="border-top"></td></tr>
        
        <tr>
            <td><strong>TOTAL BAYAR</strong></td>
            <td class="text-right"><strong>Rp <?= number_format($trx['total_bayar'], 0, ',', '.') ?></strong></td>
        </tr>
    </table>

    <div class="footer">
        Simpan struk ini sebagai bukti pembayaran yang sah.<br>
        Dicetak oleh: <?= $_SESSION['username'] ?>
    </div>

</body>
</html>