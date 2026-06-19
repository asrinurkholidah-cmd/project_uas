<?php
$conn = mysqli_connect("localhost", "root", "", "db_stok");

// Buat folder 'uploads' jika belum ada untuk menampung file upload
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

// PROSES TAMBAH DATA (C dalam CRUD + Multiple Upload + Canvas)
if (isset($_POST['simpan'])) {
    $nama_barang = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $ttd_image = $_POST['ttd_image']; // Menerima data base64 canvas

    // Handle Multiple File Upload
    $file_names = [];
    if (!empty($_FILES['lampiran']['name'][0])) {
        foreach ($_FILES['lampiran']['name'] as $key => $val) {
            $fileName = time() . '_' . $_FILES['lampiran']['name'][$key];
            $targetFilePath = "uploads/" . $fileName;
            
            if (move_uploaded_file($_FILES['lampiran']['tmp_name'][$key], $targetFilePath)) {
                $file_names[] = $fileName;
            }
        }
    }
    // Konversi array nama file ke string JSON untuk disimpan di database
    $lampiran_json = json_encode($file_names);

    // Insert ke database
    $query = "INSERT INTO barang (nama_barang, kategori, stok, lampiran, ttd_penerima) 
              VALUES ('$nama_barang', '$kategori', '$stok', '$lampiran_json', '$ttd_image')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?status=sukses");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// PROSES HAPUS DATA (D dalam CRUD)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    // Hapus file fisik terlebih dahulu
    $get_file = mysqli_query($conn, "SELECT lampiran FROM barang WHERE id=$id");
    $data = mysqli_fetch_assoc($get_file);
    $files = json_decode($data['lampiran'], true);
    if($files) {
        foreach($files as $file) {
            @unlink("uploads/" . $file);
        }
    }

    mysqli_query($conn, "DELETE FROM barang WHERE id=$id");
    header("Location: index.php");
}
?>