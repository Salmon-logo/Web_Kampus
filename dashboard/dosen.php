<?php
session_start();
include "../config/Database.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

if($_SESSION['admin']['role'] != 'dosen'){
    header("Location: ../auth/login.php");
    exit;
}

$id_dosen = $_SESSION['admin']['id'];

$queryDosen = mysqli_query($conn,"
    SELECT *
    FROM dosen
    WHERE id='$id_dosen'
");

$dosen = mysqli_fetch_assoc($queryDosen);

if(!$dosen){
    die("Data dosen tidak ditemukan");
}

/* Statistik */

$totalMahasiswa = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM mahasiswa")
);

$totalMatkul = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM matkul")
);

$totalJadwal = mysqli_num_rows(
    mysqli_query($conn,"
        SELECT *
        FROM pengajaran
        WHERE dosen_id='$id_dosen'
    ")
);

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Dosen</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins,sans-serif;
}

body{
background:#0f172a;
display:flex;
min-height:100vh;
}

.sidebar{
width:270px;
background:#020617;
padding:20px;
position:fixed;
height:100%;
}

.profile{
text-align:center;
margin-bottom:25px;
}

.profile img{
width:100px;
height:100px;
border-radius:50%;
object-fit:cover;
border:3px solid #38bdf8;
}

.profile h3{
color:white;
margin-top:10px;
}

.profile p{
color:#94a3b8;
font-size:14px;
}

.menu a{
display:block;
padding:15px;
margin-bottom:10px;
background:#1e293b;
color:white;
text-decoration:none;
border-radius:12px;
transition:.3s;
}

.menu a:hover{
background:#2563eb;
transform:translateX(5px);
}

.content{
margin-left:270px;
padding:30px;
width:100%;
}

.header{
background:#1e293b;
padding:20px;
border-radius:15px;
margin-bottom:20px;
color:white;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-bottom:20px;
}

.card{
background:linear-gradient(135deg,#1e293b,#334155);
padding:25px;
border-radius:20px;
color:white;
}

.card i{
font-size:40px;
margin-bottom:15px;
color:#38bdf8;
}

.card h2{
font-size:30px;
}

.table-box{
background:#1e293b;
padding:20px;
border-radius:15px;
color:white;
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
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

<?php if(!empty($dosen['foto'])){ ?>

<img src="../assets/uploads/<?= $dosen['foto']; ?>">

<?php }else{ ?>

<img src="../assets/uploads/default-user.png">

<?php } ?>

<h3><?= $dosen['nama']; ?></h3>
<p>NIDN : <?= $dosen['nidn']; ?></p>

</div>

<div class="menu">

<a href="dosen.php">
<i class="fas fa-home"></i>
Dashboard
</a>
<a href="?page=profil">
<img src="../assets/uploads/default-user.jpg" width="16" style="margin-right:8px;">
<i class="fas fa-user"></i> Profil Saya
</a>

<a href="../pengajaran/">
<i class="fas fa-book-open"></i>
Pengajaran
</a>

<a href="../jadwal/">
<i class="fas fa-calendar"></i>
Jadwal Mengajar
</a>

<a href="../nilai/">
<i class="fas fa-edit"></i>
Input Nilai
</a>

<a href="ganti_password_dosen.php">
<i class="fas fa-key"></i>
Ganti Password
</a>

<a href="../auth/logout.php">
<i class="fas fa-sign-out-alt"></i>
Logout
</a>

</div>

</div>

<div class="content">

<div class="header">

<h2>
Selamat Datang,
<?= $dosen['nama']; ?>
</h2>


<div class="card">

<h2>Profil Dosen</h2>

<?php
$foto = "../assets/uploads/".$dosen['foto'];

if(
    !empty($dosen['foto']) &&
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
<p>
NIDN : <?= $dosen['nidn']; ?>
</p>

</div>

<div class="cards">

<div class="card">

<i class="fas fa-book"></i>

<h2><?= $totalMatkul; ?></h2>

<p>Total Mata Kuliah</p>

</div>

<div class="card">

<i class="fas fa-users"></i>

<h2><?= $totalMahasiswa; ?></h2>

<p>Total Mahasiswa</p>

</div>

<div class="card">

<i class="fas fa-calendar"></i>

<h2><?= $totalJadwal; ?></h2>

<p>Jadwal Mengajar</p>

</div>

</div>

<div class="table-box">

<h3>Jadwal Mengajar</h3>

<table>

<tr>
<th>Hari</th>
<th>Mata Kuliah</th>
<th>Jam</th>
<th>Ruangan</th>
</tr>

<?php

$jadwal = mysqli_query($conn,"
SELECT
pengajaran.*,
matkul.nama_matkul
FROM pengajaran
JOIN matkul
ON pengajaran.matkul_id = matkul.id
WHERE pengajaran.dosen_id='$id_dosen'
");

while($row = mysqli_fetch_assoc($jadwal)){
?>

<tr>
<td><?= $row['hari']; ?></td>
<td><?= $row['nama_matkul']; ?></td>
<td><?= $row['jam']; ?></td>
<td><?= $row['ruangan']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>