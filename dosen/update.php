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

$id         = (int)$_POST['id'];
$nidn       = mysqli_real_escape_string($conn, $_POST['nidn']);
$nama       = mysqli_real_escape_string($conn, $_POST['nama']);
$id_matkul  = (int)$_POST['id_matkul'];
$email      = mysqli_real_escape_string($conn, $_POST['email']);

$fotoLama = $_POST['foto_lama'];
$namaFoto = $fotoLama;

/* ===========================
   UPLOAD FOTO BARU
=========================== */

if(
    isset($_FILES['foto']) &&
    $_FILES['foto']['name'] != ''
){

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    $ext = strtolower(
        pathinfo(
            $foto,
            PATHINFO_EXTENSION
        )
    );

    $allowed = ['jpg','jpeg','png'];

    if(!in_array($ext,$allowed)){

        echo "
        <script>
            alert('Format foto harus JPG, JPEG atau PNG');
            window.history.back();
        </script>
        ";
        exit;
    }

    $namaFoto =
        time().'_'.
        preg_replace(
            '/[^A-Za-z0-9\.\-_]/',
            '',
            $foto
        );

    move_uploaded_file(
        $tmp,
        '../assets/uploads/'.$namaFoto
    );

    if(
        !empty($fotoLama) &&
        file_exists('../assets/uploads/'.$fotoLama)
    ){
        unlink('../assets/uploads/'.$fotoLama);
    }
}

/* ===========================
   UPDATE DATABASE
=========================== */

$query = mysqli_query($conn, "

UPDATE dosen SET

nidn      = '$nidn',
nama      = '$nama',
id_matkul = '$id_matkul',
email     = '$email',
foto      = '$namaFoto'

WHERE id = '$id'

");

if($query){

    echo "
    <script>
        alert('Data dosen berhasil diperbarui');
        window.location='index.php';
    </script>
    ";

}else{

    echo '<h3>Gagal Update Data</h3>';
    echo mysqli_error($conn);

}