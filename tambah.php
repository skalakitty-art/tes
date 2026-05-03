<?php
include 'koneksi.php';

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "gambar/".$gambar);

    mysqli_query($conn,"INSERT INTO produk 
    (nama_produk,harga,deskripsi,gambar)
    VALUES('$nama','$harga','$deskripsi','$gambar')");

    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5 col-md-6">
<div class="card p-4 shadow">

<h5>Tambah Produk</h5>

<form method="POST" enctype="multipart/form-data">

<input name="nama" class="form-control mb-3" placeholder="Nama Produk">

<input name="harga" type="number" class="form-control mb-3" placeholder="Harga">

<textarea name="deskripsi" class="form-control mb-3" placeholder="Deskripsi"></textarea>

<input type="file" name="gambar" class="form-control mb-3">

<button class="btn btn-success w-100" name="submit">Simpan</button>

</form>

</div>
</div>
</body>
</html>