<?php
session_start();
include 'koneksi.php';

// Jika baru mulai dari halaman ujian.php, inisialisasi kuis baru
if (isset($_POST['mulai_ujian'])) {
    $_SESSION['nama_lengkap'] = $_POST['nama_lengkap'];
    $_SESSION['umur'] = $_POST['umur'];
    
    // Mengambil 7 doa secara acak dari tabel 'tabel_doa' sesuai phpMyAdmin
    $query = "SELECT id, nama_doa, teks_arab FROM tabel_doa ORDER BY RAND() LIMIT 7";
    $result = mysqli_query($koneksi, $query);
    
    $daftar_soal = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $daftar_soal[] = $row;
    }
    
    // Simpan 7 soal dan set index soal ke-0 (Soal Pertama)
    $_SESSION['daftar_soal'] = $daftar_soal;
    $_SESSION['index_soal'] = 0;
    $_SESSION['total_benar'] = 0;
}

// Proteksi jika diakses tanpa form nama
if (!isset($_SESSION['nama_lengkap']) || !isset($_SESSION['daftar_soal'])) {
    header("Location: ujian.php");
    exit();
}

// Ambil data soal saat ini berdasarkan index
$index_sekarang = $_SESSION['index_soal'];
$total_soal = count($_SESSION['daftar_soal']);

// Jika user mengirim jawaban dari soal sebelumnya
if (isset($_POST['kirim_jawaban'])) {
    $jawaban_benar = $_POST['jawaban_benar'];
    $jawaban_user = trim($_POST['jawaban_user']);
    
    // Cek jawaban (tidak sensitif besar/kecil huruf)
    if (strcasecmp($jawaban_user, $jawaban_benar) == 0) {
        $_SESSION['total_benar']++;
    }
    
    // Lanjut ke soal berikutnya
    $_SESSION['index_soal']++;
    $index_sekarang = $_SESSION['index_soal'];
}

// Jika sudah menyelesaikan semua 7 soal, hitung skor akhir lalu lempar ke peringkat
if ($index_sekarang >= $total_soal && $total_soal > 0) {
    $total_benar = $_SESSION['total_benar'];
    $skor_akhir = round(($total_benar / $total_soal) * 100);
    
    // Mengamankan nama yang mengandung tanda petik (') agar tidak error SQL syntax
    $nama = mysqli_real_escape_string($koneksi, $_SESSION['nama_lengkap']);
    
    // Memasukkan data ke tabel tbl_skor dengan kolom nama_lengkap
    $query_skor = "INSERT INTO tbl_skor (nama_lengkap, skor) VALUES ('$nama', '$skor_akhir')";
    mysqli_query($koneksi, $query_skor);

    header("Location: peringkat.php?selesai=true");
    exit();
}

// Ambil data doa untuk soal aktif saat ini
$soal_aktif = $_SESSION['daftar_soal'][$index_sekarang];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suara Doa - Menjawab Ujian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #16a085, #2c3e50); min-height: 100vh; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; align-items: center;}
        .quiz-card { background: white; border-radius: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.2); max-width: 650px; margin: auto; width: 100%; }
        .teks-arab { font-size: 2.2rem; color: #2c3e50; text-align: center; direction: rtl; line-height: 4rem; }
        .progress { height: 12px; border-radius: 6px; }
        .bg-custom { background-color: #16a085; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="quiz-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-custom px-3 py-2 fs-6">Peserta: <?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
            <span class="fw-bold text-muted">Soal <?= $index_sekarang + 1; ?> dari <?= $total_soal; ?></span>
        </div>
        
        <!-- Progress Bar Ujian -->
        <div class="progress mb-4">
            <div class="progress-bar bg-custom" role="progressbar" style="width: <?= (($index_sekarang + 1) / $total_soal) * 100; ?>%"></div>
        </div>

        <h3 class="fw-bold mb-4 text-center text-dark">Tebak, ini potongan doa apa?</h3>
        
        <div class="card bg-light p-4 mb-4 text-center">
            <div class="teks-arab fw-bold"><?= htmlspecialchars($soal_aktif['teks_arab']); ?></div>
        </div>

        <form action="" method="POST">
            <input type="hidden" name="jawaban_benar" value="<?= htmlspecialchars($soal_aktif['nama_doa']); ?>">
            
            <div class="mb-4">
                <label class="form-label fw-bold text-muted text-center d-block">Ketik Nama Doa di bawah ini:</label>
                <input type="text" class="form-control py-2 text-center fw-bold fs-5" name="jawaban_user" placeholder="Contoh: Doa Sebelum Tidur" required autocomplete="off" autofocus>
            </div>
            
            <button type="submit" name="kirim_jawaban" class="btn btn-success w-100 py-2.5 fw-bold bg-custom border-0 fs-5">
                <?= ($index_sekarang + 1 == $total_soal) ? '📥 Kirim Semua Jawaban & Lihat Peringkat' : 'Selanjutnya ➡️'; ?>
            </button>
        </form>
    </div>
</div>

</body>
</html>