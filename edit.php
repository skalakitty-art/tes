<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    if($_FILES['gambar']['name'] != ""){
        $gambar = $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "gambar/".$gambar);
    } else {
        $gambar = $row['gambar'];
    }

    mysqli_query($conn,"UPDATE produk SET
    nama_produk='$nama',
    harga='$harga',
    deskripsi='$deskripsi',
    gambar='$gambar'
    WHERE id='$id'");

    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5 col-md-6">
<div class="card p-4 shadow">

<h5>Edit Produk</h5>

<form method="POST" enctype="multipart/form-data">

<input name="nama" value="<?= $row['nama_produk']; ?>" class="form-control mb-3">

<input name="harga" type="number" value="<?= $row['harga']; ?>" class="form-control mb-3">

<textarea name="deskripsi" class="form-control mb-3"><?= $row['deskripsi']; ?></textarea>

<input type="file" name="gambar" class="form-control mb-3">

<button class="btn btn-primary w-100" name="submit">Update</button>

</form>

</div>
</div>
</body>
</html>