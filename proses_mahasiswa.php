<?php
session_start();
// Keamanan: Hanya Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "db_pembayaran_kampus");

// 1. PROSES SIMPAN / UPDATE
if (isset($_POST['simpan'])) {
    $id       = $_POST['id'];
    $nim      = $_POST['nim'];
    $nama     = $_POST['nama'];
    $jurusan  = $_POST['jurusan'];
    $angkatan = $_POST['angkatan'];
    $no_hp    = $_POST['no_hp']; // Ambil input No HP dari form

    if (empty($id)) {
        // --- LOGIKA INSERT (TAMBAH BARU) ---
        
        // Cek dulu apakah NIM sudah ada?
        $cek = $conn->query("SELECT id FROM mahasiswa WHERE nim = '$nim'");
        if ($cek->num_rows > 0) {
            echo "<script>alert('GAGAL: NIM $nim sudah terdaftar!'); window.location='mahasiswa.php';</script>";
            exit;
        }

        // Query Insert dengan No HP
        $sql = "INSERT INTO mahasiswa (nim, nama_lengkap, jurusan, angkatan, no_hp) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        // "sssis" artinya: String, String, String, Integer, String
        $stmt->bind_param("sssis", $nim, $nama, $jurusan, $angkatan, $no_hp);

        if ($stmt->execute()) {
            echo "<script>alert('Berhasil menambah mahasiswa baru'); window.location='mahasiswa.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data'); window.location='mahasiswa.php';</script>";
        }

    } else {
        // --- LOGIKA UPDATE (EDIT DATA) ---
        
        // Query Update dengan No HP
        $sql = "UPDATE mahasiswa SET nim=?, nama_lengkap=?, jurusan=?, angkatan=?, no_hp=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        // "sssisi" artinya: String, String, String, Integer, String, Integer (ID)
        $stmt->bind_param("sssisi", $nim, $nama, $jurusan, $angkatan, $no_hp, $id);

        if ($stmt->execute()) {
            echo "<script>alert('Data mahasiswa berhasil diperbarui'); window.location='mahasiswa.php';</script>";
        } else {
            echo "<script>alert('Gagal update data'); window.location='mahasiswa.php';</script>";
        }
    }
}

// 2. PROSES HAPUS
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];
    
    // Perhatikan: Karena ada ON DELETE CASCADE di database, 
    // Menghapus mahasiswa akan otomatis menghapus semua transaksi dan akun loginnya.
    
    $stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Data mahasiswa dan riwayat transaksinya telah dihapus'); window.location='mahasiswa.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data'); window.location='mahasiswa.php';</script>";
    }
}
?>