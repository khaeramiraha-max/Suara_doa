<?php
session_start(); // Memulai session untuk menyimpan nama dan umur sementara
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suara Doa - Ujian Hafalan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero-section {
            background: linear-gradient(135deg, #16a085 0%, #2c3e50 100%);
            color: white;
            border-radius: 0 0 30px 30px;
            padding: 40px 20px;
        }
        .form-box {
            background: #ffffff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            max-width: 500px;
            margin: -20px auto 50px;
        }
        .btn-custom {
            background-color: #16a085;
            color: white;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-custom:hover { background-color: #148f77; color: white; }
    </style>
</head>
<body>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="fw-bold">📝 Ujian Hafalan Doa</h1>
        <p class="lead opacity-75">Siapkan dirimu, ukur sejauh mana hafalan doa harianmu!</p>
    </div>
</div>

<div class="container">
    <div class="form-box text-center">
        <h4 class="fw-bold text-dark mb-3">Isi Data Dirimu Dulu Yuk!</h4>
        <p class="text-muted small">Data ini digunakan untuk mencatat namamu di papan peringkat setelah ujian selesai.</p>
        <hr class="mb-4">
        
        <!-- Form mengirim data ke halaman kuis.php -->
        <form action="kuis.php" method="POST">
            <div class="mb-3 text-start">
                <label for="nama" class="form-label fw-semibold text-muted">Nama Lengkap</label>
                <input type="text" class="form-control py-2" id="nama" name="nama_lengkap" placeholder="Masukkan nama lengkapmu..." required>
            </div>
            <div class="mb-4 text-start">
                <label for="umur" class="form-label fw-semibold text-muted">Umur (Tahun)</label>
                <input type="number" class="form-control py-2" id="umur" name="umur" placeholder="Contoh: 8" min="1" max="100" required>
            </div>
            
            <button type="submit" name="mulai_ujian" class="btn btn-custom w-100 py-2.5 mb-3">Mulai Ujian Hafalan</button>
            <a href="index.php" class="btn btn-light text-muted w-100 btn-sm">Kembali ke Beranda</a>
        </form>
    </div>
</div>

<footer class="text-center text-muted py-3">
    <small>Aplikasi Pembelajaran dan Pengujian Hafalan Doa Harian Anak Berbasis Web Menggunakan Speech Recognition
</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>