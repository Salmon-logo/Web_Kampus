<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>WEB KAMPUS</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI,sans-serif;
}

body{
    background:#0f172a;
    color:white;
}

/* NAVBAR */

nav{
    width:100%;
    padding:20px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#020617;
    position:sticky;
    top:0;
    z-index:999;
}

.logo{
    font-size:30px;
    font-weight:bold;
    color:#38bdf8;
}

nav ul{
    display:flex;
    list-style:none;
    gap:25px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    transition:.3s;
}

nav ul li a:hover{
    color:#38bdf8;
}

.btn-login{
    background:#2563eb;
    padding:10px 20px;
    border-radius:8px;
}

/* HERO */

.hero{
    min-height:90vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    flex-direction:column;
    padding:20px;
}

.hero h1{
    font-size:65px;
    margin-bottom:15px;
}

.hero span{
    color:#38bdf8;
}

.hero p{
    max-width:700px;
    font-size:18px;
    color:#cbd5e1;
}

.hero-btn{
    margin-top:30px;
}

.hero-btn a{
    text-decoration:none;
    padding:15px 30px;
    margin:5px;
    border-radius:10px;
    color:white;
}

.btn-primary{
    background:#2563eb;
}

.btn-secondary{
    background:#10b981;
}

/* STATISTIK */

.stats{
    padding:80px 8%;
}

.section-title{
    text-align:center;
    margin-bottom:40px;
    font-size:40px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.card{
    background:#1e293b;
    padding:35px;
    text-align:center;
    border-radius:20px;
    transition:.4s;
}

.card:hover{
    transform:translateY(-8px);
}

.card h2{
    font-size:45px;
    color:#38bdf8;
}

/* BERITA */

.berita{
    padding:80px 8%;
}

.berita-card{
    background:#1e293b;
    padding:25px;
    border-radius:20px;
}

/* FOOTER */

footer{
    margin-top:80px;
    background:#020617;
    padding:25px;
    text-align:center;
}

</style>
</head>
<body>

<nav>

<div class="logo">
WEB KAMPUS
</div>

<ul>
<li><a href="#">Home</a></li>
<li><a href="profil/">Profil</a></li>
<li><a href="prodi/">Prodi</a></li>
<li><a href="berita/">Berita</a></li>
<li><a href="pmb/">PMB</a></li>
<li><a href="kontak/">Kontak</a></li>
<li><a href="register/">Daftar Akun</a></li>
<li><a href="auth/login.php" class="btn-login">Login</a></li>
</ul>

</nav>

<section class="hero">

<h1>Sistem Informasi <span>Akademik</span></h1>

<p>
Website resmi kampus berbasis web yang menyediakan
layanan akademik mahasiswa, dosen dan administrasi
dalam satu sistem terintegrasi.
</p>

<div class="hero-btn">

<a href="auth/login.php" class="btn-primary">
Login Sistem
</a>

<a href="pmb/" class="btn-secondary">
Daftar PMB
</a>

</div>

</section>

<section class="stats">

<h2 class="section-title">
Statistik Kampus
</h2>

<div class="cards">

<div class="card">
<h2>500+</h2>
<p>Mahasiswa</p>
</div>

<div class="card">
<h2>50+</h2>
<p>Dosen</p>
</div>

<div class="card">
<h2>10+</h2>
<p>Program Studi</p>
</div>

<div class="card">
<h2>3000+</h2>
<p>Alumni</p>
</div>

</div>

</section>

<section class="berita">

<h2 class="section-title">
Berita Kampus
</h2>

<div class="cards">

<div class="berita-card">
<h3>Wisuda Tahun 2026</h3>
<p>
Kampus akan melaksanakan wisuda pada bulan Agustus 2026.
</p>
</div>

<div class="berita-card">
<h3>Penerimaan Mahasiswa Baru</h3>
<p>
Pendaftaran PMB Gelombang 1 telah dibuka.
</p>
</div>

<div class="berita-card">
<h3>Seminar Nasional IT</h3>
<p>
Seminar teknologi dan keamanan siber tingkat nasional.
</p>
</div>

</div>

</section>

<footer>
© 2026 WEB KAMPUS | Sistem Informasi Akademik
</footer>

</body>
</html>