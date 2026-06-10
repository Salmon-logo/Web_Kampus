<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Penerimaan Mahasiswa Baru</title>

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
    color:white;
    text-decoration:none;
}

.hero{
    text-align:center;
    padding:70px 20px;
}

.hero h1{
    font-size:50px;
    margin-bottom:10px;
}

.hero p{
    color:#cbd5e1;
}

.container{
    width:90%;
    max-width:1200px;
    margin:auto;
}

.card{
    background:#1e293b;
    padding:35px;
    border-radius:20px;
    margin-bottom:40px;
}

.card h2{
    color:#38bdf8;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
}

input,
select,
textarea{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#334155;
    color:white;
}

input[type=file]{
    padding:10px;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

.info{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-bottom:40px;
}

.box{
    background:#1e293b;
    padding:25px;
    border-radius:15px;
    text-align:center;
}

.box i{
    font-size:40px;
    color:#38bdf8;
    margin-bottom:15px;
}

footer{
    background:#020617;
    text-align:center;
    padding:20px;
    margin-top:40px;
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
<li><a href="../berita/">Berita</a></li>
<li><a href="../kontak/">Kontak</a></li>
<li><a href="../auth/login.php">Login</a></li>
</ul>

</nav>

<section class="hero">

<h1>Penerimaan Mahasiswa Baru</h1>

<p>
Pendaftaran Calon Mahasiswa Tahun Akademik 2026/2027
</p>

</section>

<div class="container">

<div class="info">

<div class="box">
<i class="fas fa-user-plus"></i>
<h3>Daftar Online</h3>
<p>Pendaftaran dapat dilakukan secara online.</p>
</div>

<div class="box">
<i class="fas fa-file-upload"></i>
<h3>Upload Berkas</h3>
<p>Unggah dokumen persyaratan dengan mudah.</p>
</div>

<div class="box">
<i class="fas fa-graduation-cap"></i>
<h3>Pilih Program Studi</h3>
<p>Pilih program studi sesuai minat.</p>
</div>

</div>

<div class="card">

<h2>Formulir Pendaftaran</h2>

<form>

<div class="form-group">
<label>Nama Lengkap</label>
<input type="text">
</div>

<div class="form-group">
<label>NIK</label>
<input type="text">
</div>

<div class="form-group">
<label>Tempat Lahir</label>
<input type="text">
</div>

<div class="form-group">
<label>Tanggal Lahir</label>
<input type="date">
</div>

<div class="form-group">
<label>Email</label>
<input type="email">
</div>

<div class="form-group">
<label>No. HP</label>
<input type="text">
</div>

<div class="form-group">
<label>Program Studi</label>
<select>
<option>D3 Teknik Informatika</option>
<option>D4 Rekayasa Keamanan Siber</option>
<option>D3 Akuntansi</option>
<option>D3 Administrasi Bisnis</option>
<option>D4 Teknologi Informasi</option>
<option>D4 Bisnis Digital</option>
</select>
</div>

<div class="form-group">
<label>Alamat</label>
<textarea></textarea>
</div>

<div class="form-group">
<label>Upload Foto</label>
<input type="file">
</div>

<div class="form-group">
<label>Upload Ijazah</label>
<input type="file">
</div>

<button type="submit">
Daftar Sekarang
</button>

</form>

</div>

</div>

<footer>
© 2026 WEB KAMPUS - PMB Online
</footer>

</body>
</html>