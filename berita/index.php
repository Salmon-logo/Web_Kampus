<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Berita Kampus</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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

/* NAVBAR */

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

/* HERO */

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

/* BERITA */

.container{
    width:90%;
    max-width:1300px;
    margin:auto;
}

.news-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
    gap:25px;
    margin-bottom:50px;
}

.news-card{
    background:#1e293b;
    border-radius:20px;
    overflow:hidden;
    transition:.4s;
}

.news-card:hover{
    transform:translateY(-10px);
    box-shadow:0 0 25px rgba(56,189,248,.3);
}

.news-image{
    height:220px;
    background:linear-gradient(135deg,#2563eb,#38bdf8);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:70px;
}

.news-content{
    padding:25px;
}

.news-date{
    color:#38bdf8;
    margin-bottom:10px;
}

.news-content h3{
    margin-bottom:15px;
}

.news-content p{
    color:#cbd5e1;
    line-height:1.6;
}

.btn{
    display:inline-block;
    margin-top:15px;
    padding:10px 20px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:10px;
}

/* FOOTER */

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
<li><a href="../prodi/">Prodi</a></li>
<li><a href="../kontak/">Kontak</a></li>
<li><a href="../auth/login.php">Login</a></li>
</ul>

</nav>

<section class="hero">

<h1>Berita Kampus</h1>

<p>
Informasi dan kegiatan terbaru di lingkungan kampus
</p>

</section>

<div class="container">

<div class="news-grid">

<div class="news-card">

<div class="news-image">
<i class="fas fa-graduation-cap"></i>
</div>

<div class="news-content">

<div class="news-date">
12 Juni 2026
</div>

<h3>Wisuda Tahun Akademik 2026</h3>

<p>
Kampus akan melaksanakan wisuda bagi seluruh
mahasiswa yang telah menyelesaikan studinya.
</p>

<a href="#" class="btn">
Baca Selengkapnya
</a>

</div>
</div>

<div class="news-card">

<div class="news-image">
<i class="fas fa-user-graduate"></i>
</div>

<div class="news-content">

<div class="news-date">
05 Juni 2026
</div>

<h3>Penerimaan Mahasiswa Baru</h3>

<p>
Gelombang pertama PMB telah dibuka untuk
seluruh calon mahasiswa baru.
</p>

<a href="#" class="btn">
Baca Selengkapnya
</a>

</div>
</div>

<div class="news-card">

<div class="news-image">
<i class="fas fa-laptop-code"></i>
</div>

<div class="news-content">

<div class="news-date">
01 Juni 2026
</div>

<h3>Seminar Nasional Teknologi</h3>

<p>
Seminar menghadirkan praktisi IT nasional
dan pakar keamanan siber.
</p>

<a href="#" class="btn">
Baca Selengkapnya
</a>

</div>
</div>

</div>

</div>

<footer>
© 2026 WEB KAMPUS
</footer>

</body>
</html>