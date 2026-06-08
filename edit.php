<?php

include 'koneksi.php';


$id = $_GET['id'];


$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id'");
$tampil = mysqli_fetch_assoc($data);


if (isset($_POST['submit'])) {
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $qty = (int)$_POST['qty'];

    
    $kirim = "UPDATE barang SET nama_barang = '$nama_barang', qty = '$qty' WHERE id = '$id'";
    mysqli_query($koneksi, $kirim);

    
    header("Location: index.php");
    mysqli_close($koneksi);
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Edit Barang</title>
  <style>
      body {
          background-color: #f7f9fa;
      }
      .shadow-soft {
          box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.05);
      }
  </style>
</head>
<body>
  
  <div class="container" style="max-width: 500px; margin-top: 120px;">
    <div class="card border-0 rounded-4 p-4 shadow-soft">
      <div class="card-body">
        <h3 class="card-title fw-bold text-dark mb-4 text-center">✏️ Edit Item Belanja</h3>
        
        <form action="" method="POST">
          <div class="mb-3">
            <label for="nama_barang" class="form-label fw-semibold text-muted">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control py-2 rounded-3" id="nama_barang" value="<?= htmlspecialchars($tampil['nama_barang']) ?>" required>
          </div>
          
          <div class="mb-4">
            <label for="qty" class="form-label fw-semibold text-muted">Jumlah (Qty)</label>
            <input type="number" name="qty" class="form-control py-2 rounded-3" id="qty" min="1" value="<?= $tampil['qty'] ?>" required>
          </div>
          
          <div class="d-flex gap-2">
            <button type="submit" name="submit" class="btn btn-warning w-100 py-2 rounded-3 fw-bold text-white">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-light w-100 py-2 rounded-3 fw-bold text-secondary">Batal</a>
          </div>
        </form>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>