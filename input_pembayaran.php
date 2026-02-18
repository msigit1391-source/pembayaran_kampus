<?php
session_start();
// Cek Login & Role Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Koneksi Database
$conn = new mysqli("localhost", "root", "", "db_pembayaran_kampus");
$mahasiswa = $conn->query("SELECT * FROM mahasiswa ORDER BY nama_lengkap ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pembayaran</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <style>
        .summary-box {
            background-color: #e7f1ff;
            border: 1px solid #0d6efd;
            border-radius: 8px;
            padding: 20px;
        }
        .status-match { color: #198754; font-weight: bold; }
        .status-diff { color: #dc3545; font-weight: bold; }
        input[type=number] { text-align: right; }
        
        /* Fix sedikit agar tampilan Select2 serasi dengan input Bootstrap */
        .select2-container--bootstrap-5 .select2-selection {
            border-color: #dee2e6;
        }
    </style>
</head>
<body class="bg-light">

<div class="d-flex">
    
    <?php include 'sidebar.php'; ?>

    <div class="w-100 p-4" style="overflow-y: auto; height: 100vh;">
        
        <h4 class="mb-4 text-secondary">
            <i class="bi bi-input-cursor-text"></i> Input Pembayaran Baru
        </h4>
        
        <form action="proses_simpan.php" method="POST" id="formPembayaran">
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            A. Data Transaksi
                        </div>
                        <div class="card-body">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Cari Mahasiswa</label>
                                <select class="form-select" name="mahasiswa_id" id="selectMahasiswa" required>
                                    <option value="">-- Ketik Nama atau NIM --</option>
                                    <?php while($mhs = $mahasiswa->fetch_assoc()): ?>
                                        <option value="<?= $mhs['id'] ?>">
                                            <?= $mhs['nim'] ?> - <?= $mhs['nama_lengkap'] ?> (<?= $mhs['jurusan'] ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <small class="text-muted">Ketik untuk mencari nama/nim</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Bayar</label>
                                <input type="date" class="form-control" name="tgl_bayar" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Total Transfer (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control border-primary fw-bold" id="total_transfer" name="total_transfer" placeholder="0" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">B. Rincian Alokasi Dana</span>
                            <button type="button" class="btn btn-sm btn-success" onclick="addRow()">
                                <i class="bi bi-plus-circle"></i> Tambah Item
                            </button>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped mb-0" id="tabelRincian">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th width="30%">Untuk Bayar Apa?</th>
                                            <th width="20%">Nominal (Rp)</th>
                                            <th width="15%">Status</th>
                                            <th width="10%">Cicilan Ke</th>
                                            <th width="20%">Sisa Hutang (Rp)</th>
                                            <th width="5%">#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <select class="form-select form-select-sm" name="jenis[]" required>
                                                    <option value="1">SPP Semester 1</option>
                                                    <option value="2">Uang Gedung</option>
                                                    <option value="3">Seragam</option>
                                                    <option value="4">Buku</option>
                                                    <option value="5">Lain-lain</option>
                                                </select>
                                            </td>
                                            <td><input type="number" class="form-control form-select-sm nominal-input" name="nominal[]" placeholder="0" oninput="hitungTotal()" required></td>
                                            <td>
                                                <select class="form-select form-select-sm" name="status[]">
                                                    <option value="Lunas">Lunas</option>
                                                    <option value="Cicilan">Cicilan</option>
                                                </select>
                                            </td>
                                            <td><input type="number" class="form-control form-select-sm" name="cicilan_ke[]" value="1"></td>
                                            <td><input type="number" class="form-control form-select-sm" name="sisa[]" value="0"></td>
                                            <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="bi bi-x"></i></button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="summary-box mt-3">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="mb-1">Validasi Data:</h5>
                        <div class="d-flex gap-4">
                            <span>Total Transfer: <strong id="view_total_transfer">Rp 0</strong></span>
                            <span>Total Rincian: <strong id="view_total_alokasi">Rp 0</strong></span>
                        </div>
                        <div class="mt-1">
                            Status: <span id="status_validasi" class="badge bg-secondary">Menunggu Input...</span>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <button type="submit" class="btn btn-primary btn-lg w-100" id="btnSimpan" disabled>
                            <i class="bi bi-save"></i> SIMPAN TRANSAKSI
                        </button>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // --- AKTIVASI PENCARIAN DROPDOWN ---
    $(document).ready(function() {
        $('#selectMahasiswa').select2({
            theme: 'bootstrap-5', // Menggunakan tema Bootstrap agar rapi
            width: '100%',
            placeholder: 'Ketik Nama atau NIM...'
        });
    });

    // --- LOGIKA HITUNG DUIT (Sama seperti sebelumnya) ---
    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
    }

    function addRow() {
        const table = document.getElementById('tabelRincian').getElementsByTagName('tbody')[0];
        const newRow = table.insertRow();
        newRow.innerHTML = `
            <td>
                <select class="form-select form-select-sm" name="jenis[]" required>
                    <option value="1">SPP Semester 1</option>
                    <option value="2">Uang Gedung</option>
                    <option value="3">Seragam</option>
                    <option value="4">Buku</option>
                    <option value="5">Lain-lain</option>
                </select>
            </td>
            <td><input type="number" class="form-control form-select-sm nominal-input" name="nominal[]" placeholder="0" oninput="hitungTotal()" required></td>
            <td>
                <select class="form-select form-select-sm" name="status[]">
                    <option value="Lunas">Lunas</option>
                    <option value="Cicilan">Cicilan</option>
                </select>
            </td>
            <td><input type="number" class="form-control form-select-sm" name="cicilan_ke[]" value="1"></td>
            <td><input type="number" class="form-control form-select-sm" name="sisa[]" value="0"></td>
            <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="bi bi-x"></i></button></td>
        `;
    }

    function removeRow(btn) {
        const row = btn.parentNode.parentNode;
        row.parentNode.removeChild(row);
        hitungTotal();
    }

    const inputTotalTransfer = document.getElementById('total_transfer');
    inputTotalTransfer.addEventListener('input', hitungTotal);

    function hitungTotal() {
        let totalTransfer = parseFloat(inputTotalTransfer.value) || 0;
        let inputs = document.getElementsByClassName('nominal-input');
        let totalAlokasi = 0;

        for (let i = 0; i < inputs.length; i++) {
            totalAlokasi += parseFloat(inputs[i].value) || 0;
        }

        document.getElementById('view_total_transfer').innerText = formatRupiah(totalTransfer);
        document.getElementById('view_total_alokasi').innerText = formatRupiah(totalAlokasi);

        const statusEl = document.getElementById('status_validasi');
        const btnSimpan = document.getElementById('btnSimpan');

        if (totalTransfer === 0) {
            statusEl.innerText = "Masukkan nominal transfer dulu";
            statusEl.className = "badge bg-secondary";
            btnSimpan.disabled = true;
        } else if (totalTransfer === totalAlokasi) {
            statusEl.innerText = "DATA COCOK (BALANCE)";
            statusEl.className = "badge bg-success fs-6";
            btnSimpan.disabled = false;
        } else {
            let selisih = totalTransfer - totalAlokasi;
            statusEl.innerText = "TIDAK COCOK (Selisih: " + formatRupiah(selisih) + ")";
            statusEl.className = "badge bg-danger fs-6";
            btnSimpan.disabled = true;
        }
    }
</script>

</body>
</html>