<?php

include '../config/Database.php';

$id = $_POST['id'];

$dosen = $_POST['dosen_id'];
$matkul = $_POST['matkul_id'];

$hari = $_POST['hari'];
$jam = $_POST['jam'];
$ruangan = $_POST['ruangan'];

$query = mysqli_query($conn,

"UPDATE pengajaran SET

dosen_id='$dosen',
matkul_id='$matkul',
hari='$hari',
jam='$jam',
ruangan='$ruangan'

WHERE id='$id'
");

if($query){

    header("Location: index.php");

}else{

    echo "Gagal update";

}