<?php

include '../config/Database.php';

// ================= DATA =================

$id         = $_POST['id'];
$nidn       = $_POST['nidn'];
$nama       = $_POST['nama'];
$id_matkul  = $_POST['id_matkul'];


// ================= UPDATE =================

$query = mysqli_query($conn, "

UPDATE dosen SET

nidn       = '$nidn',
nama       = '$nama',
id_matkul  = '$id_matkul'

WHERE id   = '$id'

");


// ================= HASIL =================

if($query){

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location='index.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Gagal update');
        window.history.back();
    </script>
    ";

}

?>