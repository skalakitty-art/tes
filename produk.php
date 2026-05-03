<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background: linear-gradient(135deg,#667eea,#764ba2); }
.card { border-radius:15px; transition:0.3s; }
.card:hover { transform:scale(1.05); }
.img-box {
    height:200px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#fff;
}
.img-box img {
    max-width:100%;
    max-height:100%;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand" href="home.php">Skincare</a>
<div>
<a href="home.php" class="btn btn-light btn-sm">Home</a>
<a href="about.php" class="btn btn-info btn-sm">About</a>
<a href="kontak.php" class="btn btn-secondary btn-sm">Kontak</a>
<a href="admin.php" class="btn btn-warning btn-sm">Admin</a>
</div>
</div>
</nav>

<div class="container py-5">
<h2 class="text-center text-white mb-4">Daftar Produk</h2>

<div class="row">
<?php while($row = mysqli_fetch_assoc($data)) { ?>
<div class="col-md-4 mb-4">
<div class="card shadow">

<div class="img-box">
<img src="gambar/<?= $row['gambar']; ?>">
</div>

<div class="card-body">
<h5>
<a href="detail.php?id=<?= $row['id']; ?>" style="text-decoration:none;">
<?= $row['nama_produk']; ?>
</a>
</h5>

<p class="text-success fw-bold">
Rp <?= number_format($row['harga']); ?>
</p>

<p><?= $row['deskripsi']; ?></p>
</div>

</div>
</div>
<?php } ?>
</div>

</div>

</body>
</html>