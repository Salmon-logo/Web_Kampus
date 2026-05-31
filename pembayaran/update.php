<?php

include '../config/Database.php';

$id           = $_POST['id'];
$mahasiswa_id = $_POST['mahasiswa_id'];
$tanggal      = $_POST['tanggal'];
$nominal      = $_POST['nominal'];
$status       = $_POST['status'];

$query = mysqli_query($conn, "

UPDATE pembayaran SET

mahasiswa_id='$mahasiswa_id',
tanggal='$tanggal',
nominal='$nominal',
status='$status'

WHERE id='$id'

");

if($query){

    header("Location:index.php");

}else{

    echo "Gagal Update";

}