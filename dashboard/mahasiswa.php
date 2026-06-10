<?php
session_start();
include "../config/Database.php";

/* CEK LOGIN */
if(!isset($_SESSION['mahasiswa'])){
    header("Location: ../auth/login.php");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';

$mahasiswa_id = (int) $_SESSION['mahasiswa']['id'];

/* AMBIL DATA MAHASISWA */
$queryMhs = mysqli_query($conn,"
    SELECT *
    FROM mahasiswa
    WHERE id='$mahasiswa_id'
    LIMIT 1
");

if(!$queryMhs){
    die("Query Error : ".mysqli_error($conn));
}

$mahasiswa = mysqli_fetch_assoc($queryMhs);

if(!$mahasiswa){
    die("Data mahasiswa tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Mahasiswa</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    display:flex;
    min-height:100vh;
    background:#0f172a;
}

.sidebar{
    width:260px;
    background:#020617;
    padding:20px;
}

.profile{
    text-align:center;
    margin-bottom:25px;
}

.profile img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #00c6ff;
    box-shadow:0 0 15px rgba(0,198,255,.5);
}

.card img{
    box-shadow:0 0 15px rgba(0,198,255,.4);
}

.profile p{
    color:#94a3b8;
    font-size:14px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:14px;
    margin-bottom:10px;
    border-radius:10px;
    background:#1e293b;
}

.sidebar a:hover{
    background:#2563eb;
}

.content{
    flex:1;
    padding:30px;
    color:white;
}

.card{
    background:#1e293b;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#2563eb;
    padding:12px;
}

table td{
    background:#334155;
    padding:12px;
}

</style>
</head>
<body>

<div class="sidebar">

<div class="profile">

<?php
$foto = "../assets/uploads/".$mahasiswa['foto'];

if(
    !empty($mahasiswa['foto']) &&
    file_exists($foto)
){
?>

<img src="<?= $foto; ?>">

<?php } else { ?>

<img src="../assets/uploads/1.jpg">

<?php } ?>

<h3><?= htmlspecialchars($mahasiswa['nama']); ?></h3>
<p><?= htmlspecialchars($mahasiswa['nim']); ?></p>

</div>

<a href="?page=dashboard">
<i class="fas fa-home"></i> Dashboard
</a>

<a href="?page=profil">
<img src="../assets/uploads/1.jpg" width="16" style="margin-right:8px;">
<i class="fas fa-user"></i> Profil Saya
</a>

<a href="?page=krs">
<i class="fas fa-book"></i> KRS
</a>

<a href="?page=khs">
<i class="fas fa-graduation-cap"></i> KHS
</a>

<a href="?page=jadwal">
<i class="fas fa-calendar"></i> Jadwal
</a>

<a href="?page=pembayaran">
<i class="fas fa-money-bill"></i> Pembayaran
</a>

<a href="?page=pengumuman">
<i class="fas fa-bullhorn"></i> Pengumuman
</a>

<a href="ganti_password.php">
<i class="fas fa-key"></i>
Ganti Password
</a>

<a href="../auth/logout.php">
<i class="fas fa-sign-out-alt"></i> Logout
</a>

</div>

<div class="content">

<?php

switch($page){

case 'dashboard':
?>

<div class="card">

<h2>Dashboard Mahasiswa</h2>

<p>Selamat datang <b><?= $mahasiswa['nama']; ?></b></p>

<p>NIM : <?= $mahasiswa['nim']; ?></p>

<p>Jurusan : <?= $mahasiswa['jurusan']; ?></p>

</div>

<?php
break;

case 'profil':
?>

<div class="card">

<h2>Profil Mahasiswa</h2>

<?php
$foto = "../assets/uploads/".$mahasiswa['foto'];

if(
    !empty($mahasiswa['foto']) &&
    file_exists($foto)
){
?>

<img
src="<?= $foto; ?>"
width="180"
height="180"
style="
object-fit:cover;
border-radius:20px;
border:3px solid #00c6ff;
margin-bottom:20px;
">

<?php } else { ?>

<img
src="../assets/uploads/default-user.jpg"
width="180"
height="180"
style="
object-fit:cover;
border-radius:20px;
border:3px solid #00c6ff;
margin-bottom:20px;
">

<?php } ?>

<p><b>NIM :</b>
<?= htmlspecialchars($mahasiswa['nim']); ?>
</p>

<p><b>Nama :</b>
<?= htmlspecialchars($mahasiswa['nama']); ?>
</p>

<p><b>Jurusan :</b>
<?= htmlspecialchars($mahasiswa['jurusan']); ?>
</p>

</div>

<?php
break;
case 'krs':

$dataKrs = mysqli_query($conn,"
SELECT
matkul.kode_matkul,
matkul.nama_matkul,
matkul.sks
FROM krs
JOIN matkul
ON krs.matkul_id = matkul.id
WHERE krs.mahasiswa_id='$mahasiswa_id'
");
?>

<div class="card">

<h2>KRS Saya</h2>

<table>

<tr>
<th>Kode</th>
<th>Mata Kuliah</th>
<th>SKS</th>
</tr>

<?php while($row=mysqli_fetch_assoc($dataKrs)){ ?>

<tr>
<td><?= $row['kode_matkul']; ?></td>
<td><?= $row['nama_matkul']; ?></td>
<td><?= $row['sks']; ?></td>
</tr>

<?php } ?>

</table>

</div>

<?php
break;

case 'khs':
?>

<div class="card">

<h2>KHS Saya</h2>

<table>

<tr>
<th>Semester</th>
<th>IPK</th>
</tr>

<tr>
<td>1</td>
<td>3.50</td>
</tr>

<tr>
<td>2</td>
<td>3.75</td>
</tr>

</table>

</div>

<?php
break;

case 'jadwal':

$dataJadwal = mysqli_query($conn,"
SELECT
pengajaran.*,
dosen.nama AS dosen,
matkul.nama_matkul
FROM pengajaran
JOIN dosen
ON pengajaran.dosen_id=dosen.id
JOIN matkul
ON pengajaran.matkul_id=matkul.id
");
?>

<div class="card">

<h2>Jadwal Kuliah</h2>

<table>

<tr>
<th>Hari</th>
<th>Mata Kuliah</th>
<th>Dosen</th>
<th>Jam</th>
<th>Ruangan</th>
</tr>

<?php while($row=mysqli_fetch_assoc($dataJadwal)){ ?>

<tr>
<td><?= $row['hari']; ?></td>
<td><?= $row['nama_matkul']; ?></td>
<td><?= $row['dosen']; ?></td>
<td><?= $row['jam']; ?></td>
<td><?= $row['ruangan']; ?></td>
</tr>

<?php } ?>

</table>

</div>

<?php
break;

case 'pembayaran':

$dataBayar = mysqli_query($conn,"
SELECT *
FROM pembayaran
WHERE mahasiswa_id='$mahasiswa_id'
ORDER BY tanggal DESC
");
?>

<div class="card">

<h2>Data Pembayaran</h2>

<table>

<tr>
<th>Tanggal</th>
<th>Nominal</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($dataBayar)){ ?>

<tr>
<td><?= $row['tanggal']; ?></td>
<td>Rp <?= number_format($row['nominal']); ?></td>
<td><?= $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</div>

<?php
break;

case 'pengumuman':
?>

<div class="card">

<h2>Pengumuman Kampus</h2>

<p>
Pengisian KRS Semester Ganjil dibuka mulai tanggal 1 Agustus 2026.
</p>

</div>

<?php
break;

default:
?>

<div class="card">
<h2>Halaman Tidak Ditemukan</h2>
</div>

<?php
}

?>

</div>

</body>
</html>