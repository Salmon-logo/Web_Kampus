<?php

include '../config/Database.php';

$id = $_POST['id'];
$kode = $_POST['kode_matkul'];
$nama = $_POST['nama_matkul'];
$sks = $_POST['sks'];

$query = mysqli_query($conn,
"UPDATE matkul SET

kode_matkul='$kode',
nama_matkul='$nama',
sks='$sks'

WHERE id='$id'
");

if($query){

    header("Location: index.php");

}else{

    echo "Gagal update";

}