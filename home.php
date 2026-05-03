<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>FiqStore</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: url('https://images.unsplash.com/photo-1608248597279-f99d160bfcbc') no-repeat center center/cover;
    min-height: 100vh;
    position: relative;
}

/* overlay */
body::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    top: 0;
    left: 0;
    pointer-events: none;
}

/* konten */
.main {
    position: relative;
    z-index: 2;
    color: white;
}

/* hero */
.hero {
    height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

/* fitur */
.box {
    background: rgba(255,255,255,0.1);
    padding: 20px;
    border-radius: 15px;
    transition: 0.3s;
}
.box:hover {
    transform: scale(1.05);
}
</style>

</head>

<body>

<div class="main">

<!-- 🔥 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand fw-bold" href="home.php">FiqStore</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link active" href="home.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="produk.php">Produk</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="kontak.php">Kontak</a>
</li>

</ul>
</div>
</div>
</nav>

<!-- 🔥 HERO -->
<div class="hero">
<div>
<h1 class="fw-bold display-4">FiqStore ✨</h1>
<p class="lead">Toko skincare terpercaya untuk kulit sehat & glowing</p>

<a href="produk.php" class="btn btn-outline-light btn-lg mt-3 shadow">
    Lihat Produk →
</a>

</div>
</div>

<!-- 🔥 FITUR -->
<div class="container pb-5 text-center">

<h4 class="mb-4">Kenapa Pilih Kami?</h4>

<div class="row">

<div class="col-md-4 mb-3">
<div class="box">
<h5>🌿 Natural</h5>
<p>Aman untuk semua jenis kulit</p>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="box">
<h5>✨ Glow</h5>
<p>Mencerahkan wajah</p>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="box">
<h5>💧 Hydrating</h5>
<p>Menjaga kelembapan kulit</p>
</div>
</div>

</div>

</div>

<!-- 🔥 FOOTER -->
<footer class="bg-dark text-center text-white py-3">
<p class="mb-0">© 2026 FiqStore</p>
</footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>