<?php
include 'koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow text-center">

<img src="gambar/<?= $row['gambar']; ?>" width="300">

<h3><?= $row['nama_produk']; ?></h3>
<p class="text-success">Rp <?= number_format($row['harga']); ?></p>
<p><?= $row['deskripsi']; ?></p>

<a href="produk.php" class="btn btn-dark">Kembali</a>

</div>
</div>

</body>
</html>