<?php

include '../config/Database.php';
include '../classes/Krs.php';

$krs = new Krs($conn);

$mahasiswa = $_POST['mahasiswa_id'];
$matkul = $_POST['matkul_id'];
$nilai = $_POST['nilai'];

$simpan = $krs->tambah(
    $mahasiswa,
    $matkul,
    $nilai
);

if($simpan){

    echo "
    <script>
        alert('Data KRS berhasil ditambahkan');
        window.location='index.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Data gagal disimpan');
        window.history.back();
    </script>
    ";

}