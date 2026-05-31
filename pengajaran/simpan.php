<?php

include '../config/Database.php';

$dosen = $_POST['dosen_id'];
$matkul = $_POST['matkul_id'];
$hari = $_POST['hari'];
$jam = $_POST['jam'];
$ruangan = $_POST['ruangan'];

$query = mysqli_query($conn,

"INSERT INTO pengajaran
(dosen_id,matkul_id,hari,jam,ruangan)

VALUES
('$dosen',
'$matkul',
'$hari',
'$jam',
'$ruangan')
");

if($query){

    header("Location: index.php");

}else{

    echo "Gagal simpan";

}