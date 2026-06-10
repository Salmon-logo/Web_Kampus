<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kontak Kampus</title>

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

nav{
    background:#020617;
    padding:20px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    color:#38bdf8;
    font-size:28px;
    font-weight:bold;
}

nav ul{
    display:flex;
    gap:25px;
    list-style:none;
}

nav a{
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

.contact-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:30px;
    margin-bottom:50px;
}

.card{
    background:#1e293b;
    border-radius:20px;
    padding:30px;
}

.card h2{
    color:#38bdf8;
    margin-bottom:20px;
}

.info{
    margin-bottom:20px;
}

.info i{
    color:#38bdf8;
    margin-right:10px;
}

.form-group{
    margin-bottom:15px;
}

input,
textarea{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#334155;
    color:white;
}

textarea{
    height:120px;
    resize:none;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
}

.map{
    margin-top:20px;
    border-radius:15px;
    overflow:hidden;
}

footer{
    background:#020617;
    text-align:center;
    padding:20px;
}

@media(max-width:768px){

.contact-grid{
    grid-template-columns:1fr;
}

.hero h1{
    font-size:40px;
}

}

</style>
</head>
<body>

<nav>

<div class="logo">
WEB KAMPUS
</div>

<ul>
<li><a href="../">Home</a></li>
<li><a href="../profil/">Profil</a></li>
<li><a href="../prodi/">Prodi</a></li>
<li><a href="../berita/">Berita</a></li>
<li><a href="../auth/login.php">Login</a></li>
</ul>

</nav>

<section class="hero">

<h1>Hubungi Kami</h1>

<p>
Silakan hubungi kami untuk informasi akademik
dan pendaftaran mahasiswa baru.
</p>

</section>

<div class="container">

<div class="contact-grid">

<div class="card">

<h2>Informasi Kampus</h2>

<div class="info">
<i class="fas fa-map-marker-alt"></i>
Jl. Kampus No. 01, Kupang
</div>

<div class="info">
<i class="fas fa-phone"></i>
+62 812 3456 7890
</div>

<div class="info">
<i class="fas fa-envelope"></i>
info@webkampus.ac.id
</div>

<div class="info">
<i class="fab fa-whatsapp"></i>
+62 812 3456 7890
</div>

<div class="map">

<iframe
src="https://maps.google.com/maps?q=kupang&t=&z=13&ie=UTF8&iwloc=&output=embed"
width="100%"
height="250"
style="border:0;">
</iframe>

</div>

</div>

<div class="card">

<h2>Kirim Pesan</h2>

<form>

<div class="form-group">
<input type="text" placeholder="Nama Lengkap">
</div>

<div class="form-group">
<input type="email" placeholder="Email">
</div>

<div class="form-group">
<input type="text" placeholder="Subjek">
</div>

<div class="form-group">
<textarea placeholder="Pesan"></textarea>
</div>

<button type="submit">
Kirim Pesan
</button>

</form>

</div>

</div>

</div>

<footer>
© 2026 WEB KAMPUS
</footer>

</body>
</html>