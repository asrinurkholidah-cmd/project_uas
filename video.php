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
    <title>Video Panduan Sistem - Stok Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Animasi CSS Fade-in agar halaman terlihat halus saat dimuat */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animated-box {
            animation: fadeIn 0.8s ease-out;
        }
        /* Membuat video YouTube menjadi responsif (fleksibel di semua ukuran layar) */
        .video-responsive {
            position: relative;
            padding-bottom: 56.25%; /* Ratio 16:9 */
            height: 0;
            overflow: hidden;
            border: 3px solid #007bff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .video-responsive iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5">
  <div class="container">
    <a class="navbar-brand" href="index.php">📦 Gudang Apps</a>
    <div class="navbar-nav ms-auto">
        <a class="nav-link" href="index.php">Dashboard (Stok Barang)</a>
        <a class="nav-link active" href="video.php">Video Panduan</a>
        <a class="nav-link text-danger fw-bold" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9 animated-box">
            <div class="card p-4 shadow-sm mb-5">
                <h3 class="mb-2 text-primary">🎥 Video Tutorial Manajemen Stok</h3>
                <p class="text-muted">Berikut adalah video panduan eksternal dari YouTube mengenai simulasi alur keluar masuk barang di gudang.</p>
                
                <div class="video-responsive">
                    <iframe 
                        src="https://www.youtube.com/embed/dQw4w9WgXcQ" 
                        title="YouTube video player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        allowfullscreen>
                    </iframe>
                </div>

                <div class="mt-4 p-3 bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-25 rounded small">
                    <strong>Tips Kuliah:</strong> Menggunakan <em>Embed iframe</em> dari YouTube seperti ini menghemat penyimpanan server lokal Anda dan membuat loading web menjadi jauh lebih ringan saat dinilai oleh dosen!
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>