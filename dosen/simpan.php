<?php

include '../config/Database.php';

// ================= DATA =================

$nidn       = $_POST['nidn'];
$nama       = $_POST['nama'];
$id_matkul  = $_POST['id_matkul'];


// ================= SIMPAN DATABASE =================

$query = mysqli_query($conn, "

INSERT INTO dosen
(
    nidn,
    nama,
    id_matkul
)

VALUES
(
    '$nidn',
    '$nama',
    '$id_matkul'
)

");


// ================= HASIL =================

if($query){

    header("Location: index.php");

}else{

    echo "Gagal simpan";

}

?>