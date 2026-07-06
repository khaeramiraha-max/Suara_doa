<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suara Doa - Beranda Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f4f7f6; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .hero-section {
            background: linear-gradient(135deg, #16a085 0%, #2c3e50 100%);
            color: white;
            border-radius: 0 0 30px 30px;
            padding: 50px 20px;
        }
        .logo-container {
            margin: 30px auto;
            max-width: 400px;
        }
        .logo-muslim {
            width: 100%;
            height: auto;
            max-height: 220px;
            object-fit: contain;
            filter: drop-shadow(0px 5px 10px rgba(0,0,0,0.1));
        }
        .action-box {
            background: #ffffff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            max-width: 500px;
            margin: 0 auto;
        }
        .btn-menu {
            border-radius: 10px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-belajar {
            background-color: #16a085;
            color: white;
            border: none;
        }
        .btn-belajar:hover {
            background-color: #148f77;
            color: white;
        }
    </style>
</head>
<body>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Suara Doa Anak</h1>
        <p class="lead opacity-75 mb-0">Media Interaktif Menghafal dan Mempelajari Doa-Doa Harian dengan Mudah</p>
    </div>
</div>

<div class="container text-center">
    
    <div class="logo-container">
        <img src="muslim.jpg" alt="Logo Muslim Muslimah" class="logo-muslim">
    </div>

    <div class="action-box mb-5">
        <p class="text-muted mb-4 small fw-medium">Mencari ilmu adalah jalan menuju surga! Yuk, klik tombol di bawah ini untuk mulai belajar doa-doa harian kesayangan Rasulullah!</p>
        <div class="d-grid gap-2 col-10 mx-auto">
            <a href="belajar.php" class="btn btn-menu btn-belajar">
                📖 Masuk Ke Menu Belajar
            </a>
        </div>
    </div>

</div>

<footer class="text-center text-muted py-3">
    <small>Aplikasi Pembelajaran dan Pengujian Hafalan Doa Harian Anak Berbasis Web Menggunakan Speech Recognition
</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>