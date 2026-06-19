<?php
session_start();
// Proteksi Halaman: Jika tidak ada session login, paksa user kembali ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Koneksi Database
$conn = mysqli_connect("localhost", "root", "", "db_stok");

// Jika koneksi gagal
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Query untuk mengambil data barang
$query = "SELECT * FROM barang ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Stok Barang</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <style>
        /* Gaya visual untuk area tanda tangan digital */
        #canvas-ttd { 
            border: 2px dashed #007bff; 
            background-color: #f8f9fa; 
            cursor: crosshair; 
            border-radius: 4px;
            display: block;
            max-width: 100%;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">📦 Gudang Apps</a>
    <div class="navbar-nav ms-auto">
        <a class="nav-link active" href="index.php">Dashboard (Stok Barang)</a>
        <a class="nav-link" href="video.php">Video Panduan</a>
        <a class="nav-link text-danger fw-bold" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📦 Dashboard Manajemen Stok</h2>
        <div>
            <a href="video.php" class="btn btn-outline-secondary me-2">
                🎥 Lihat Video Panduan
            </a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Barang Baru
            </button>
        </div>
    </div>

    <audio id="audio-success" src="https://www.soundjay.com/buttons/sounds/button-5.mp3"></audio>

    <div class="card shadow p-4 mb-5">
        <div class="table-responsive">
            <table id="tabelStok" class="table table-striped table-bordered align-middle w-100">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status (Konversi Data)</th>
                        <th>Lampiran (Multiple)</th>
                        <th>Tanda Tangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['nama_barang']); ?></strong></td>
                        <td><?= htmlspecialchars($row['kategori']); ?></td>
                        <td><?= $row['stok']; ?> pcs</td>
                        <td>
                            <?php 
                            if($row['stok'] == 0) {
                                echo '<span class="badge bg-danger p-2">Habis</span>';
                            } elseif($row['stok'] < 10) {
                                echo '<span class="badge bg-warning text-dark p-2">Menipis</span>';
                            } else {
                                echo '<span class="badge bg-success p-2">Aman</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <?php 
                            // Decode data JSON lampiran file
                            $files = json_decode($row['lampiran'], true);
                            if(!empty($files)) {
                                foreach($files as $file) {
                                    echo "<a href='uploads/$file' target='_blank' class='d-block text-truncate small text-decoration-none text-primary mb-1'>📁 $file</a>";
                                }
                            } else {
                                echo "<span class='text-muted small'>Tidak ada file</span>";
                            }
                            ?>
                        </td>
                        <td>
                            <?php if(!empty($row['ttd_penerima'])): ?>
                                <img src="<?= $row['ttd_penerima']; ?>" width="100" class="border bg-white rounded" alt="TTD">
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="proses.php?hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="proses.php" method="POST" enctype="multipart/form-data" id="formBarang">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalTambahLabel">Form Tambah Data Stok</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Laptop ASUS Vivobook" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Kategori</label>
                <input type="text" name="kategori" class="form-control" placeholder="Contoh: Elektronik" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Jumlah Stok</label>
                <input type="number" name="stok" class="form-control" min="0" placeholder="0" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Upload Lampiran/Dokumen (Bisa pilih banyak file)</label>
                <input type="file" name="lampiran[]" class="form-control" multiple required>
                <div class="form-text">Anda bisa menyeleksi lebih dari 1 file gambar/PDF sekaligus.</div>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold d-block">Tanda Tangan Konfirmasi Petugas</label>
                <canvas id="canvas-ttd" width="450" height="180"></canvas>
                <button type="button" class="btn btn-secondary btn-sm mt-2" id="clear-canvas">Bersihkan Tanda Tangan</button>
                <input type="hidden" name="ttd_image" id="ttd_image" required>
            </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan ke Database</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    // 1. Inisialisasi DataTables (Otomatis mengaktifkan fitur Pencarian & Urutan Data)
    $('#tabelStok').DataTable({
        "language": {
            "search": "Cari Data Barang:",
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
            "infoEmpty": "Tidak ada data tersedia",
            "paginate": {
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        }
    });

    // 2. Logika Canvas Tanda Tangan Digital yang Akurat di Dalam Modal
    const canvas = document.getElementById('canvas-ttd');
    const ctx = canvas.getContext('2d');
    let drawing = false;

    // Fungsi kalkulasi posisi koordinat mouse/sentuhan yang pas terhadap posisi elemen Canvas
    function getMousePos(canvasDom, e) {
        const rect = canvasDom.getBoundingClientRect();
        return {
            x: (e.clientX || (e.touches && e.touches[0] ? e.touches[0].clientX : 0)) - rect.left,
            y: (e.clientY || (e.touches && e.touches[0] ? e.touches[0].clientY : 0)) - rect.top
        };
    }

    // --- EVENT UNTUK PERANGKAT DESKTOP (MOUSE) ---
    canvas.addEventListener('mousedown', function(e) {
        drawing = true;
        const pos = getMousePos(canvas, e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    });

    canvas.addEventListener('mousemove', function(e) {
        if (!drawing) return;
        const pos = getMousePos(canvas, e);
        ctx.lineWidth = 3;
        ctx.lineCap = 'round';
        ctx.strokeStyle = '#000000'; // Warna tinta hitam
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    });

    canvas.addEventListener('mouseup', function() {
        drawing = false;
        // Konversi guratan gambar canvas menjadi string data Base64
        document.getElementById('ttd_image').value = canvas.toDataURL();
    });

    // --- EVENT UNTUK PERANGKAT LAYAR SENTUH (HP / TABLET) ---
    canvas.addEventListener('touchstart', function(e) {
        if (e.target == canvas) e.preventDefault(); // Cegah layar geser/scroll saat menggambar
        drawing = true;
        const pos = getMousePos(canvas, e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    }, { passive: false });

    canvas.addEventListener('touchmove', function(e) {
        if (e.target == canvas) e.preventDefault();
        if (!drawing) return;
        const pos = getMousePos(canvas, e);
        ctx.lineWidth = 3;
        ctx.lineCap = 'round';
        ctx.strokeStyle = '#000000';
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    }, { passive: false });

    canvas.addEventListener('touchend', function() {
        drawing = false;
        document.getElementById('ttd_image').value = canvas.toDataURL();
    });

    // --- TOMBOL RESET CANVAS ---
    $('#clear-canvas').click(function() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        document.getElementById('ttd_image').value = ''; // Kosongkan input hidden kembali
    });

    // 3. Efek Audio saat Form Dikirim (Submit)
    $('#formBarang').submit(function(e) {
        // Validasi jika tanda tangan masih kosong
        if(document.getElementById('ttd_image').value === "") {
            alert("Harap bubuhkan tanda tangan petugas terlebih dahulu!");
            e.preventDefault();
            return false;
        }
        document.getElementById('audio-success').play();
    });
});
</script>

</body>
</html>