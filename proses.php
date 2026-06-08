<?php

include 'koneksi.php';


if (isset($_POST['tambah'])) {
    $nama_barang = $_POST['nama_barang'];
    $qty = $_POST['qty'];

    
    $nama_barang = mysqli_real_escape_string($koneksi, $nama_barang);
    $qty = (int)$qty;

  
    $query = "INSERT INTO barang (nama_barang, qty, status) VALUES ('$nama_barang', '$qty', 'belum')";
    $hasil = mysqli_query($koneksi, $query);

    if ($hasil) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($koneksi);
    }
}


if (isset($_GET['ubah_status'])) {
    $id = (int)$_GET['id'];
    $status_sekarang = $_GET['ubah_status'];
    
    
    $status_baru = ($status_sekarang == 'belum') ? 'sudah' : 'belum';

    $query = "UPDATE barang SET status = '$status_baru' WHERE id = $id";
    mysqli_query($koneksi, $query);
    
    header("Location: index.php");
    exit;
}


if (isset($_GET['hapus'])) {
    $id = (int)$_GET['id'];

    $query = "DELETE FROM barang WHERE id = $id";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit;
}
?>