<?php

include '../config/Database.php';

$mahasiswa = $_POST['mahasiswa_id'];
$tanggal = $_POST['tanggal'];
$nominal = $_POST['nominal'];
$status = $_POST['status'];

$query = mysqli_query($conn,

"INSERT INTO pembayaran
(mahasiswa_id,tanggal,nominal,status)

VALUES
('$mahasiswa',
'$tanggal',
'$nominal',
'$status')
");

if($query){

    header("Location: index.php");

}else{

    echo "Gagal simpan";

}