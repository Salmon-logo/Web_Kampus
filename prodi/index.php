<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Program Studi</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#0f172a;
    color:white;
}

nav{
    background:#020617;
    padding:20px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:28px;
    font-weight:bold;
    color:#38bdf8;
}

nav ul{
    display:flex;
    gap:25px;
    list-style:none;
}

nav ul li a{
    text-decoration:none;
    color:white;
}

.hero{
    text-align:center;
    padding:80px 20px;
}

.hero h1{
    font-size:55px;
    margin-bottom:15px;
}

.hero p{
    color:#cbd5e1;
}

.container{
    width:90%;
    max-width:1300px;
    margin:auto;
}

.prodi-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
    margin-bottom:60px;
}

.card{
    background:#1e293b;
    padding:30px;
    border-radius:20px;
    transition:.4s;
    border:1px solid rgba(255,255,255,.05);
}

.card:hover{
    transform:translateY(-10px);
    box-shadow:0 0 25px rgba(56,189,248,.3);
}

.icon{
    font-size:50px;
    color:#38bdf8;
    margin-bottom:20px;
}

.card h3{
    margin-bottom:10px;
}

.card p{
    color:#cbd5e1;
    line-height:1.6;
}

footer{
    background:#020617;
    text-align:center;
    padding:20px;
}

</style>
</head>
<body>

<nav>

<div class="logo">WEB KAMPUS</div>

<ul>
<li><a href="../">Home</a></li>
<li><a href="../profil/">Profil</a></li>
<li><a href="../berita/">Berita</a></li>
<li><a href="../kontak/">Kontak</a></li>
<li><a href="../auth/login.php">Login</a></li>
</ul>

</nav>

<section class="hero">

<h1>Program Studi</h1>

<p>
Daftar Program Studi yang tersedia di WEB KAMPUS
</p>

</section>

<div class="container">

<div class="prodi-grid">

<div class="card">
<div class="icon">
<i class="fas fa-laptop-code"></i>
</div>
<h3>D3 Teknik Informatika</h3>
<p>
Mempelajari pemrograman, basis data,
jaringan komputer dan pengembangan aplikasi.
</p>
</div>

<div class="card">
<div class="icon">
<i class="fas fa-shield-halved"></i>
</div>
<h3>D4 Rekayasa Keamanan Siber</h3>
<p>
Fokus pada keamanan jaringan,
forensik digital dan ethical hacking.
</p>
</div>

<div class="card">
<div class="icon">
<i class="fas fa-calculator"></i>
</div>
<h3>D3 Akuntansi</h3>
<p>
Menghasilkan lulusan profesional
di bidang keuangan dan perpajakan.
</p>
</div>

<div class="card">
<div class="icon">
<i class="fas fa-briefcase"></i>
</div>
<h3>D3 Administrasi Bisnis</h3>
<p>
Mempelajari manajemen bisnis,
administrasi dan kewirausahaan.
</p>
</div>

<div class="card">
<div class="icon">
<i class="fas fa-globe"></i>
</div>
<h3>D4 Teknologi Informasi</h3>
<p>
Pengembangan sistem informasi,
cloud computing dan teknologi modern.
</p>
</div>

<div class="card">
<div class="icon">
<i class="fas fa-chart-line"></i>
</div>
<h3>D4 Bisnis Digital</h3>
<p>
Menggabungkan teknologi dan bisnis
untuk era transformasi digital.
</p>
</div>

</div>

</div>

<footer>
© 2026 WEB KAMPUS
</footer>

</body>
</html>