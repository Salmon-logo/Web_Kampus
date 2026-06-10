<?php

session_start();

if(
    !isset($_SESSION['admin']) ||
    $_SESSION['admin']['role'] != 'admin'
){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

/* ===========================
   VALIDASI ID
=========================== */

if(!isset($_GET['id'])){

    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

/* ===========================
   AMBIL DATA DOSEN
=========================== */

$data = mysqli_query(
    $conn,
    "SELECT * FROM dosen WHERE id='$id'"
);

if(mysqli_num_rows($data) == 0){

    echo "
    <script>
        alert('Data dosen tidak ditemukan');
        window.location='index.php';
    </script>
    ";
    exit;
}

$row = mysqli_fetch_assoc($data);

/* ===========================
   HAPUS FOTO
=========================== */

if(
    !empty($row['foto']) &&
    file_exists("../assets/uploads/".$row['foto'])
){
    unlink("../assets/uploads/".$row['foto']);
}

/* ===========================
   HAPUS DATA DATABASE
=========================== */

$hapus = mysqli_query(
    $conn,
    "DELETE FROM dosen WHERE id='$id'"
);

if($hapus){

    echo "
    <script>
        alert('Data dosen berhasil dihapus');
        window.location='index.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Gagal menghapus data');
        window.location='index.php';
    </script>
    ";

}
?>