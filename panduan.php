<?php
session_start();
// Proteksi Halaman: Jika belum login, tendang kembali ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan & Media Sistem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Fitur Animasi CSS: Efek kartu muncul perlahan (Fade In) */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animated-card {
            animation: fadeIn 1s ease-out;
        }
        .video-container {
            border: 4px solid #007bff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5">
  <div class="container">
    <a class="navbar-brand" href="index.php">📦 Gudang Apps</a>
    <div class="navbar-nav ms-auto">
        <a class="nav-link" href="index.php">Dashboard</a>
        <a class="nav-link active" href="panduan.php">Panduan & Media</a>
        <a class="nav-link text-danger fw-bold" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 animated-card">
            <div class="card p-4 shadow-sm mb-4">
                <h3 class="mb-3 text-primary">🎥 Video Panduan Penggunaan Sistem</h3>
                <p class="text-muted">Tonton video di bawah ini untuk memahami alur manajemen stok, input barang, dan tanda tangan digital menggunakan Canvas.</p>
                
                <div class="video-container text-center bg-dark">
                    <video width="100%" height="auto" controls poster="https://via.placeholder.com/800x450.png?text=Klik+Untuk+Putar+Video">
                        <source src="assets/video/panduan_stok.mp4" type="video/mp4">
                        Browser Anda tidak mendukung pemutar video HTML5.
                    </video>
                </div>
            </div>

            <div class="card p-4 shadow-sm mb-5">
                <h4 class="mb-3 text-success">🎵 Audio SOP Logistik Gudang</h4>
                <p class="text-muted">Dengarkan instruksi lisan singkat mengenai peraturan pengecekan barang masuk dan keluar.</p>
                
                <div class="bg-light p-3 border rounded text-center">
                    <audio controls class="w-100">
                        <source src="assets/audio/sop_gudang.mp3" type="audio/mpeg">
                        Browser Anda tidak mendukung pemutar audio HTML5.
                    </audio>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>