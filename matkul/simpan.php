<?php

include '../config/Database.php';

$kode = $_POST['kode_matkul'];
$nama = $_POST['nama_matkul'];
$sks = $_POST['sks'];

$query = mysqli_query($conn,
"INSERT INTO matkul
(kode_matkul,nama_matkul,sks)

VALUES
('$kode','$nama','$sks')
");

if($query){

    header("Location: index.php");

}else{

    echo "Gagal simpan";

}