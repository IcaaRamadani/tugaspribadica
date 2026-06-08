<?php
include 'koneksi.php';


$query_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang");
$data_total = mysqli_fetch_assoc($query_total);
$total_barang = $data_total['total'];

$query_sudah = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang WHERE status='sudah'");
$data_sudah = mysqli_fetch_assoc($query_sudah);
$sudah_dibeli = $data_sudah['total'];


$persentase = 0;
if ($total_barang > 0) {
    $persentase = round(($sudah_dibeli / $total_barang) * 100);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e1e6e9;
        }
        .shadow-soft {
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>

<div class="container" style="max-width: 600px; margin-top: 100px;">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-2">
            <span class="fs-3">🛒</span>
            <h1 class="h3 mb-0 fw-bold text-dark">Daftar Belanja</h1>
        </div>
        <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold"><?php echo $total_barang; ?> item</span>
    </div>

    <div class="card border-0 rounded-4 p-3 shadow-soft mb-4">
        <form action="proses.php" method="POST" class="row g-2">
            <div class="col-7">
                <input type="text" name="nama_barang" class="form-control py-2 rounded-3" placeholder="Nama barang..." required>
            </div>
            <div class="col-2">
                <input type="number" name="qty" class="form-control py-2 rounded-3" placeholder="Qty" min="1" value="1" required>
            </div>
            <div class="col-3 d-grid">
                <button type="submit" name="tambah" class="btn btn-primary py-2 rounded-3 fw-bold">+ Tambah</button>
            </div>
        </form>
    </div>

    <div class="card border-0 rounded-4 p-4 shadow-soft mb-4">
        <div class="d-flex justify-content-between text-muted small mb-2">
            <span><?php echo $sudah_dibeli; ?> dari <?php echo $total_barang; ?> sudah dibeli</span>
            <span class="text-primary fw-bold"><?php echo $persentase; ?>%</span>
        </div>
        <div class="progress rounded-pill" style="height: 8px;">
            <div class="progress-bar bg-primary" role="progressbar" style="width: <?php echo $persentase; ?>%;" aria-valuenow="<?php echo $persentase; ?>" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>

    <div class="card border-0 rounded-4 p-3 shadow-soft">
        <h5 class="fw-bold mb-3 text-dark">Daftar Item</h5>
        <div class="list-group list-group-flush">
            <?php
            $query_barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id DESC");
            
            if (mysqli_num_rows($query_barang) == 0) {
                echo "<p class='text-muted text-center py-3 m-0'>Belum ada barang di daftar belanja.</p>";
            } else {
                while ($row = mysqli_fetch_assoc($query_barang)) {
                    $dicoret = ($row['status'] == 'sudah') ? 'text-decoration-line-through text-muted' : '';
                    $checked = ($row['status'] == 'sudah') ? 'checked' : '';
            ?>
                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-2">
                    <div class="d-flex align-items-center gap-3">
                        <input class="form-check-input" type="checkbox" <?php echo $checked; ?> style="transform: scale(1.2); cursor: pointer;" onclick="window.location.href='proses.php?id=<?php echo $row['id']; ?>&ubah_status=<?php echo $row['status']; ?>'">
                        <span class="<?php echo $dicoret; ?> fw-semibold text-dark">
                            <?php echo htmlspecialchars($row['nama_barang']); ?> 
                            <span class="badge bg-light text-secondary border ms-2">x<?php echo $row['qty']; ?></span>
                        </span>
                    </div>
                    
                    <div>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning border-0 rounded-3 me-1">✏️</a>
                        <a href="proses.php?id=<?php echo $row['id']; ?>&hapus=true" class="btn btn-sm btn-outline-danger border-0 rounded-3" onclick="return confirm('Hapus barang ini?')">🗑️</a>
                    </div>
                </div>
            <?php 
                } 
            }
            ?>
        </div>
    </div>

</div> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>