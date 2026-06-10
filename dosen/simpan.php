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

$nidn      = mysqli_real_escape_string($conn, $_POST['nidn']);
$nama      = mysqli_real_escape_string($conn, $_POST['nama']);
$id_matkul = (int) $_POST['id_matkul'];
$email     = mysqli_real_escape_string($conn, $_POST['email']);

$namaFoto = '';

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

    if(!in_array($ext, $allowed)){

        echo "
        <script>
            alert('Format foto harus JPG, JPEG atau PNG');
            window.history.back();
        </script>
        ";
        exit;
    }

    $namaFoto =
        time() . '_' .
        preg_replace(
            '/[^A-Za-z0-9\.\-_]/',
            '',
            $foto
        );

    move_uploaded_file(
        $tmp,
        '../assets/uploads/' . $namaFoto
    );
}

$query = mysqli_query($conn, "

INSERT INTO dosen
(
    nidn,
    nama,
    id_matkul,
    email,
    foto
)
VALUES
(
    '$nidn',
    '$nama',
    '$id_matkul',
    '$email',
    '$namaFoto'
)

");

if($query){

    echo "
    <script>
        alert('Data dosen berhasil ditambahkan');
        window.location='index.php';
    </script>
    ";

}else{

    echo "
    <h3>Gagal Menyimpan Data</h3>
    ";
    
    echo mysqli_error($conn);
}