<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

$data = mysqli_query($conn, "

SELECT pembayaran.*,
mahasiswa.nama

FROM pembayaran

JOIN mahasiswa
ON pembayaran.mahasiswa_id = mahasiswa.id

ORDER BY pembayaran.tanggal DESC

");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>Laporan Pembayaran</h1>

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
<th>Mahasiswa</th>
<th>Tanggal</th>
<th>Nominal</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['tanggal']; ?></td>

<td>
Rp. <?= number_format($row['nominal'],0,',','.'); ?>
</td>

<td><?= $row['status']; ?></td>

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