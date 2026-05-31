<?php

include '../config/Database.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM pengajaran
WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

$dosen = mysqli_query($conn,
"SELECT * FROM dosen");

$matkul = mysqli_query($conn,
"SELECT * FROM matkul");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

<div class="card-modern">

<h2>Edit Pengajaran</h2>

<form action="update.php" method="POST">

<input type="hidden"
name="id"
value="<?= $row['id']; ?>">

<div class="mb-3">

<label>Dosen</label>

<select
name="dosen_id"
class="form-control">

<?php
while($d = mysqli_fetch_assoc($dosen)){
?>

<option
value="<?= $d['id']; ?>"

<?= $row['dosen_id']==$d['id']
? 'selected' : ''; ?>>

<?= $d['nama']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Mata Kuliah</label>

<select
name="matkul_id"
class="form-control">

<?php
while($m = mysqli_fetch_assoc($matkul)){
?>

<option
value="<?= $m['id']; ?>"

<?= $row['matkul_id']==$m['id']
? 'selected' : ''; ?>>

<?= $m['nama_matkul']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Hari</label>

<input type="text"
name="hari"
class="form-control"
value="<?= $row['hari']; ?>">

</div>

<div class="mb-3">

<label>Jam</label>

<input type="text"
name="jam"
class="form-control"
value="<?= $row['jam']; ?>">

</div>

<div class="mb-3">

<label>Ruangan</label>

<input type="text"
name="ruangan"
class="form-control"
value="<?= $row['ruangan']; ?>">

</div>

<button class="btn btn-warning">

Update

</button>

</form>

</div>

</div>

</body>
</html>