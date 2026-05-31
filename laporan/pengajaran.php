<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

$data = mysqli_query($conn, "

SELECT

pengajaran.*,
dosen.nama AS nama_dosen,
matkul.nama_matkul

FROM pengajaran

LEFT JOIN dosen
ON pengajaran.dosen_id = dosen.id

LEFT JOIN matkul
ON pengajaran.matkul_id = matkul.id

ORDER BY pengajaran.hari ASC

");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>Laporan Pengajaran</h1>

    <div>

        <a href="index.php"
        class="btn btn-secondary">

            Kembali

        </a>

        <button
        onclick="window.print()"
        class="btn btn-success">

            Print

        </button>

    </div>

</div>

<div class="card-modern p-3">

<table class="table table-dark table-hover">

<thead>

<tr>

<th>No</th>
<th>Dosen</th>
<th>Mata Kuliah</th>
<th>Hari</th>
<th>Jam</th>
<th>Ruangan</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama_dosen']; ?></td>

<td><?= $row['nama_matkul']; ?></td>

<td><?= $row['hari']; ?></td>

<td><?= $row['jam']; ?></td>

<td><?= $row['ruangan']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<style>
@media print{
.sidebar,.btn,footer,.navbar{
display:none!important;
}
.main{
width:100%;
margin:0;
padding:0;
}
}
</style>

<?php include '../layouts/footer.php'; ?>