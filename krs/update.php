<?php

include '../config/Database.php';
include '../classes/Krs.php';

$krs = new Krs($conn);

$id = $_POST['id'];
$nilai = $_POST['nilai'];

$update = $krs->update(
    $id,
    $nilai
);

if($update){

    echo "
    <script>
        alert('Nilai berhasil diupdate');
        window.location='index.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Gagal mengupdate nilai');
        window.history.back();
    </script>
    ";

}