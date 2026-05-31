<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

$data = mysqli_query($conn, "

SELECT *
FROM matkul
ORDER BY nama_matkul ASC

");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>Laporan Mata Kuliah</h1>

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
<th>Kode MK</th>
<th>Nama Mata Kuliah</th>
<th>SKS</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>
<td><?= $row['kode_matkul']; ?></td>
<td><?= $row['nama_matkul']; ?></td>
<td><?= $row['sks']; ?></td>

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