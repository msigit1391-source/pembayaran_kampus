<?php
session_start();

// 1. CEK LOGIN
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 2. KONEKSI DATABASE
$host = "localhost"; $user = "root"; $pass = ""; $db = "db_pembayaran_kampus";
$conn = new mysqli($host, $user, $pass, $db);

// ==========================================
// PERBAIKAN DI SINI (Inisialisasi Variabel)
// ==========================================
$search_query = ""; // Kita set kosong dulu agar tidak error "Undefined variable"
$where_clause = ""; 

// 3. LOGIKA FILTER USER (MAHASISWA CUMA LIHAT DATA SENDIRI)
if ($_SESSION['role'] == 'mahasiswa') {
    $my_id = $_SESSION['mahasiswa_id'];
    $where_clause = " WHERE t.mahasiswa_id = '$my_id' "; // Filter awal
}

// 4. QUERY HEADER DASAR
$sql_header = "SELECT t.*, m.nama_lengkap, m.nim, m.jurusan, m.no_hp 
               FROM transaksi t 
               JOIN mahasiswa m ON t.mahasiswa_id = m.id " . $where_clause;

// 5. LOGIKA PENCARIAN (SEARCH)
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $keyword = $conn->real_escape_string($_GET['q']);
    $search_query = $_GET['q']; // Isi variabel dengan kata kunci pencarian

    // Cek apakah sebelumnya sudah ada WHERE atau belum
    if ($_SESSION['role'] == 'mahasiswa') {
        // Jika mahasiswa, tambahkan AND (karena sudah ada WHERE id sendiri)
        $sql_header .= " AND (t.no_referensi LIKE '%$keyword%') ";
    } else {
        // Jika admin, tambahkan WHERE baru
        $sql_header .= " WHERE (m.nama_lengkap LIKE '%$keyword%' OR t.no_referensi LIKE '%$keyword%') ";
    }
}

// 6. EKSEKUSI QUERY
$sql_header .= " ORDER BY t.created_at DESC";
$result_header = $conn->query($sql_header);
?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .accordion-button:not(.collapsed) {
            background-color: #e7f1ff;
            color: #0c63e4;
        }
        .table-detail th { background-color: #f8f9fa; font-size: 0.9rem; }
        .table-detail td { font-size: 0.9rem; }
    </style>
</head>
<body class="bg-light">

<?php

// Koneksi
$conn = new mysqli("localhost", "root", "", "db_pembayaran_kampus");
$role = $_SESSION['role'];
$username = $_SESSION['username'];
$mhs_id = $_SESSION['mahasiswa_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Lihat Pembayaran</title>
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
            <h2>Lihat Pembayaran</h2>
            <span class="text-muted">Selamat Datang, <?= ucfirst($username) ?></span>
        </div>

        <div class="container">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="mb-0">Riwayat Transaksi dan Cetak Laporan</h3>
            <p class="text-muted small">Menampilkan semua pembayaran masuk</p>
        </div>

        <div class="col-md-6">
            <form action="" method="GET" class="d-flex">
                <input type="text" name="q" class="form-control me-2" placeholder="Cari Nama / No. Ref..." value="<?= $search_query ?>">
                <button class="btn btn-primary" type="submit">Cari</button>
                <?php if($search_query): ?>
                    <a href="view_pembayaran.php" class="btn btn-outline-secondary ms-2">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
<form action="cetak_laporan.php" method="GET" target="_blank" class="row g-2 align-items-end mb-4 border p-2 rounded bg-white">
    <div class="col-auto">
        <label class="small fw-bold">Dari Tanggal</label>
        <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?= date('Y-m-01') ?>" required>
    </div>
    <div class="col-auto">
        <label class="small fw-bold">Sampai Tanggal</label>
        <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-sm btn-dark">
            <i class="bi bi-printer"></i> Cetak Laporan
        </button>
    </div>
</form>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="accordion" id="accordionPembayaran">
                
                <?php if ($result_header->num_rows > 0): ?>
                    <?php while($row = $result_header->fetch_assoc()): ?>
                        <?php 
                            // Format Tanggal & Rupiah
                            $tgl = date('d M Y', strtotime($row['tgl_bayar']));
                            $total = "Rp " . number_format($row['total_bayar'], 0, ',', '.');
                            $trx_id = $row['id'];
                            $collapse_id = "collapse" . $trx_id;
                        ?>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading<?= $trx_id ?>">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapse_id ?>">
                                    <div class="row w-100 align-items-center">
                                        <div class="col-md-3">
                                            <span class="fw-bold text-dark"><?= $row['no_referensi'] ?></span><br>
                                            <small class="text-muted"><?= $tgl ?></small>
                                        </div>
                                        <div class="col-md-4">
                                            <span class="text-uppercase fw-bold"><?= $row['nama_lengkap'] ?></span><br>
                                            <small class="text-muted"><?= $row['nim'] ?> - <?= $row['jurusan'] ?></small>
                                        </div>
                                        <div class="col-md-3 text-end">
                                            <span class="badge bg-primary fs-6"><?= $total ?></span>
                                        </div>
                                        <div class="col-md-2 text-end pe-4">
                                            <small class="text-primary">Lihat Rincian</small>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            
                            <div id="<?= $collapse_id ?>" class="accordion-collapse collapse" data-bs-parent="#accordionPembayaran">
                                <div class="accordion-body bg-white">
                                    <h6 class="text-secondary border-bottom pb-2">Rincian Alokasi Dana:</h6>
                                    
                                    <table class="table table-sm table-bordered table-detail mb-0">
                                        <thead>
                                            <tr>
                                                <th>Jenis Pembayaran</th>
                                                <th class="text-end">Nominal</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Cicilan Ke</th>
                                                <th class="text-end">Sisa Tagihan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // QUERY MENGAMBIL DETAIL BERDASARKAN ID TRANSAKSI INI
                                            $sql_detail = "SELECT td.*, k.nama_pembayaran 
                                                           FROM transaksi_detail td 
                                                           JOIN kategori_pembayaran k ON td.kategori_id = k.id 
                                                           WHERE td.transaksi_id = '$trx_id'";
                                            $result_detail = $conn->query($sql_detail);
                                            
                                            while($detail = $result_detail->fetch_assoc()):
                                                $nominal_item = number_format($detail['nominal'], 0, ',', '.');
                                                $sisa_item = number_format($detail['sisa_tagihan'], 0, ',', '.');
                                                
                                                // Warna Badge Status
                                                $badge_color = ($detail['status_pembayaran'] == 'Lunas') ? 'bg-success' : 'bg-warning text-dark';
                                            ?>
                                            <tr>
                                                <td><?= $detail['nama_pembayaran'] ?></td>
                                                <td class="text-end fw-bold">Rp <?= $nominal_item ?></td>
                                                <td class="text-center">
                                                    <span class="badge <?= $badge_color ?>"><?= $detail['status_pembayaran'] ?></span>
                                                </td>
                                                <td class="text-center"><?= $detail['cicilan_ke'] ?></td>
                                                <td class="text-end text-danger">Rp <?= $sisa_item ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
<?php
// --- LOGIKA GENERATE PESAN WHATSAPP (UPDATE STATUS) ---

// 1. Format Nomor HP (08xx -> 628xx)
$hp_db = $row['no_hp'];
if (substr($hp_db, 0, 1) == '0') {
    $hp_wa = '62' . substr($hp_db, 1);
} else {
    $hp_wa = $hp_db;
}

// 2. Ambil Detail Item + STATUS PEMBAYARAN
$id_transaksi_ini = $row['id'];
// Pastikan memilih kolom status_pembayaran dan cicilan_ke
$q_detail_wa = $conn->query("SELECT d.nominal, d.status_pembayaran, d.cicilan_ke, k.nama_pembayaran 
                             FROM transaksi_detail d 
                             JOIN kategori_pembayaran k ON d.kategori_id = k.id 
                             WHERE d.transaksi_id = '$id_transaksi_ini'");

// 3. Rakit Pesan Teks
$pesan  = "*BUKTI PEMBAYARAN KAMPUS*%0A";
$pesan .= "--------------------------------------%0A";
$pesan .= "Yth. " . $row['nama_lengkap'] . "%0A";
$pesan .= "NIM: " . $row['nim'] . "%0A";
$pesan .= "Tanggal: " . date('d-m-Y', strtotime($row['created_at'])) . "%0A%0A";
$pesan .= "Rincian Pembayaran:%0A";

while($d_wa = $q_detail_wa->fetch_assoc()) {
    // Logika Text Status (Lunas / Cicilan ke-X)
    $status_txt = $d_wa['status_pembayaran'];
    if ($status_txt == 'Cicilan') {
        $status_txt .= " ke-" . $d_wa['cicilan_ke'];
    }

    // Format: - Nama Pembayaran (Status) : Rp Nominal
    $pesan .= "- " . $d_wa['nama_pembayaran'] . " _(" . $status_txt . ")_ : Rp " . number_format($d_wa['nominal'],0,',','.') . "%0A";
}

$pesan .= "%0A*TOTAL: Rp " . number_format($row['total_bayar'],0,',','.') . "*%0A";
$pesan .= "--------------------------------------%0A";
$pesan .= "Terima kasih telah melakukan pembayaran.";
$pesan .= "%0A_Simpan pesan ini sebagai bukti sah._";

// 4. Buat Link
$link_wa = "https://wa.me/$hp_wa?text=$pesan";
?>


                                    <div class="mt-3 text-end">
                                        <a href="<?= $link_wa ?>" target="_blank" class="btn btn-sm btn-success">
                                            <i class="bi bi-whatsapp"></i> Kirim WA
                                        </a>
                                        
                                        <a href="cetak_struk.php?id=<?= $trx_id ?>" target="_blank" class="btn btn-sm btn-secondary">
                                         <i class="bi bi-printer"></i> Cetak Struk</a>

                                        <a href="#" class="btn btn-sm btn-danger">Hapus Transaksi</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="p-5 text-center text-muted">
                        <h4>Belum ada data transaksi.</h4>
                        <p>Silakan input pembayaran baru.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>