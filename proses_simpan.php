<?php
// 1. KONEKSI DATABASE
// Sesuaikan dengan setting XAMPP/Hosting Anda
$host = "localhost";
$user = "root";       // User default XAMPP
$pass = "";           // Password default XAMPP (kosong)
$db   = "db_pembayaran_kampus";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}

// 2. CEK APAKAH ADA DATA YANG DIKIRIM (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil Data Header (Transaksi)
    $mahasiswa_id = $_POST['mahasiswa_id'];
    $tgl_bayar    = $_POST['tgl_bayar'];
    $total_bayar  = $_POST['total_transfer'];
    
    // Buat Nomor Referensi Unik Otomatis (Format: TRX-TIMESTAMP)
    $no_referensi = "TRX-" . date("YmdHis") . rand(100,999);
    
    // Ambil Data Detail (Array)
    // Karena di HTML namanya "jenis[]", maka di PHP ini jadi Array
    $jenis_bayar = $_POST['jenis'];       // Array Kategori ID
    $nominals    = $_POST['nominal'];     // Array Nominal
    $status      = $_POST['status'];      // Array Status (Lunas/Cicilan)
    $cicilan_ke  = $_POST['cicilan_ke'];  // Array Cicilan Ke
    $sisa_tagihan= $_POST['sisa'];        // Array Sisa Tagihan

    // ==============================================================
    // MULAI TRANSAKSI DATABASE (PENTING!)
    // ==============================================================
    // Kita pakai fitur ini agar: Jika simpan Detail GAGAL, maka Header juga BATAL disimpan.
    // Data harus masuk semua, atau tidak sama sekali (All or Nothing).
    
    $conn->begin_transaction();

    try {
        // A. SIMPAN KE TABEL HEADER (transaksi)
        $sql_header = "INSERT INTO transaksi (no_referensi, mahasiswa_id, tgl_bayar, total_bayar, metode_bayar, keterangan) VALUES (?, ?, ?, ?, 'Transfer', 'Input via Web App')";
        
        $stmt = $conn->prepare($sql_header);
        // "sisd" artinya: String, Integer, String, Double (Decimal)
        $stmt->bind_param("sisd", $no_referensi, $mahasiswa_id, $tgl_bayar, $total_bayar);
        
        if (!$stmt->execute()) {
            throw new Exception("Gagal menyimpan Header Transaksi");
        }

        // Ambil ID Transaksi yang baru saja dibuat (Untuk dipakai di tabel detail)
        $last_transaksi_id = $conn->insert_id;

        // B. SIMPAN KE TABEL DETAIL (Looping Array)
        $sql_detail = "INSERT INTO transaksi_detail (transaksi_id, kategori_id, nominal, status_pembayaran, cicilan_ke, sisa_tagihan) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_detail = $conn->prepare($sql_detail);

        // Kita hitung berapa baris data yang dikirim
        $jumlah_item = count($jenis_bayar);

        for ($i = 0; $i < $jumlah_item; $i++) {
            // Ambil data per baris
            $kategori_id_val = $jenis_bayar[$i];
            $nominal_val     = $nominals[$i];
            $status_val      = $status[$i];
            $cicilan_val     = $cicilan_ke[$i];
            $sisa_val        = $sisa_tagihan[$i];

            // Validasi sederhana: Jangan simpan jika nominal 0 atau kosong
            if ($nominal_val > 0) {
                // "iidssd" -> integer, integer, double, string, integer, double
                $stmt_detail->bind_param("iidssd", $last_transaksi_id, $kategori_id_val, $nominal_val, $status_val, $cicilan_val, $sisa_val);
                
                if (!$stmt_detail->execute()) {
                    throw new Exception("Gagal menyimpan Detail Transaksi pada baris ke-" . ($i+1));
                }
            }
        }

        // C. JIKA SEMUA SUKSES -> COMMIT (Simpan Permanen)
        $conn->commit();
        
        // Redirect atau Tampilkan Pesan Sukses
        echo "<script>
                alert('BERHASIL! Transaksi telah disimpan dengan No Ref: $no_referensi');
                window.location.href='input_pembayaran.php';
              </script>";

    } catch (Exception $e) {
        // D. JIKA ADA ERROR -> ROLLBACK (Batalkan Semua)
        $conn->rollback();
        echo "<script>
                alert('GAGAL: " . $e->getMessage() . "');
                window.history.back();
              </script>";
    }

    // Tutup Statement
    $stmt->close();
    if(isset($stmt_detail)) $stmt_detail->close();
}

// Tutup Koneksi
$conn->close();
?>