<?php
session_start();
include '../config/Database.php';

/* CHECK ADMIN */
if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

/* AMBIL ID */
$id = $_GET['id'] ?? null;

if($id){

    // OPTIONAL: hapus foto dulu
    $q = mysqli_query($conn, "SELECT foto FROM mahasiswa WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);

    if(!empty($data['foto'])){
        $path = "../assets/uploads/" . $data['foto'];

        if(file_exists($path)){
            unlink($path);
        }
    }

    // hapus data
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");

}

/* kembali */
header("Location: index.php");
exit;