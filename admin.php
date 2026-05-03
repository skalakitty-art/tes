<?php 
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:#f6f7f9;
}
.card {
    border-radius:15px;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="card p-4 shadow">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Dashboard Produk</h4>
    <a href="produk.php" class="btn btn-secondary btn-sm">← Kembali ke Produk</a>
</div>

<!-- 🔥 TOMBOL TAMBAH -->
<a href="tambah.php" class="btn btn-success mb-3">+ Tambah Produk</a>

<table class="table table-hover align-middle text-center">
<thead class="table-dark">
<tr>
<th>Gambar</th>
<th>Nama</th>
<th>Harga</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$data = mysqli_query($conn,"SELECT * FROM produk");

if(!$data){
    die("Error: " . mysqli_error($conn));
}

while($row = mysqli_fetch_assoc($data)){
?>
<tr>

<td>
<img src="gambar/<?php echo $row['gambar']; ?>" width="80">
</td>

<td><?php echo $row['nama_produk']; ?></td>

<td class="text-success fw-bold">
Rp <?php echo number_format($row['harga']); ?>
</td>

<td>
<!-- 🔥 EDIT -->
<a href="edit.php?id=<?php echo $row['id']; ?>" 
class="btn btn-warning btn-sm">Edit</a>

<!-- 🔥 HAPUS -->
<a href="hapus.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin mau hapus?')">
Hapus
</a>
</td>

</tr>
<?php } ?>
</tbody>

</table>

</div>
</div>

</body>
</html>