<?php
session_start();
// Cek Login & Role Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Koneksi Database
$conn = new mysqli("localhost", "root", "", "db_pembayaran_kampus");

// Logika Pencarian
$search = "";
$query = "SELECT * FROM mahasiswa ";
if (isset($_GET['q'])) {
    $search = $conn->real_escape_string($_GET['q']);
    $query .= "WHERE nama_lengkap LIKE '%$search%' OR nim LIKE '%$search%' ";
}
$query .= "ORDER BY angkatan DESC, nama_lengkap ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="d-flex">
    <?php include 'sidebar.php'; ?>

    <div class="p-4 w-100">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Data Mahasiswa</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMahasiswa" onclick="resetForm()">
                <i class="bi bi-person-plus"></i> Tambah Mahasiswa
            </button>
        </div>

        <form action="" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Cari Nama atau NIM..." value="<?= $search ?>">
                <button class="btn btn-secondary" type="submit">Cari</button>
            </div>
        </form>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Jurusan</th>
                            <th>Angkatan</th>
                            <th>No HP/WA</th> <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nim'] ?></td>
                            <td><?= $row['nama_lengkap'] ?></td>
                            <td><?= $row['jurusan'] ?></td>
                            <td><?= $row['angkatan'] ?></td>
                            <td><?= $row['no_hp'] ?></td> <td class="text-end">
                                <button class="btn btn-sm btn-warning me-1" 
                                    onclick="editData('<?= $row['id'] ?>', '<?= $row['nim'] ?>', '<?= $row['nama_lengkap'] ?>', '<?= $row['jurusan'] ?>', '<?= $row['angkatan'] ?>', '<?= $row['no_hp'] ?>')"
                                    data-bs-toggle="modal" data-bs-target="#modalMahasiswa">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                
                                <a href="proses_mahasiswa.php?aksi=hapus&id=<?= $row['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin hapus? PERINGATAN: Semua riwayat transaksi mahasiswa ini akan ikut terhapus!')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMahasiswa" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Tambah Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses_mahasiswa.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="id_mhs"> 
                    
                    <div class="mb-3">
                        <label>NIM</label>
                        <input type="text" name="nim" id="nim" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jurusan</label>
                        <select name="jurusan" id="jurusan" class="form-select" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Akuntansi">Akuntansi</option>
                            <option value="Manajemen">Manajemen</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Angkatan</label>
                        <input type="number" name="angkatan" id="angkatan" class="form-control" value="<?= date('Y') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Nomor WhatsApp</label>
                        <input type="text" name="no_hp" id="no_hp" class="form-control" placeholder="Contoh: 08123456789" required>
                        <small class="text-muted">Gunakan format angka (08...)</small>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // FUNGSI 1: Reset Form untuk mode Tambah
    function resetForm() {
        document.getElementById('modalLabel').innerText = 'Tambah Mahasiswa';
        document.getElementById('id_mhs').value = '';
        document.getElementById('nim').value = '';
        document.getElementById('nama').value = '';
        document.getElementById('jurusan').value = '';
        document.getElementById('angkatan').value = '<?= date("Y") ?>';
        document.getElementById('no_hp').value = ''; // Kosongkan HP
    }

    // FUNGSI 2: Isi Form untuk mode Edit
    // Menerima parameter tambahan: no_hp
    function editData(id, nim, nama, jurusan, angkatan, no_hp) {
        document.getElementById('modalLabel').innerText = 'Edit Mahasiswa';
        document.getElementById('id_mhs').value = id;
        document.getElementById('nim').value = nim;
        document.getElementById('nama').value = nama;
        document.getElementById('jurusan').value = jurusan;
        document.getElementById('angkatan').value = angkatan;
        document.getElementById('no_hp').value = no_hp; // Isi input HP dari data tabel
    }
</script>

</body>
</html>