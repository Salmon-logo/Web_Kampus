<?php

include '../config/Database.php';

/*
|--------------------------------------------------------------------------
| AMBIL DATA
|--------------------------------------------------------------------------
*/

$nim      = mysqli_real_escape_string($conn,$_POST['nim']);
$nama     = mysqli_real_escape_string($conn,$_POST['nama']);
$jurusan  = mysqli_real_escape_string($conn,$_POST['jurusan']);

/*
|--------------------------------------------------------------------------
| PASSWORD AWAL = NIM
|--------------------------------------------------------------------------
*/

$password = password_hash(
    $nim,
    PASSWORD_DEFAULT
);

$wajib_ganti_password = 1;

/*
|--------------------------------------------------------------------------
| UPLOAD FOTO
|--------------------------------------------------------------------------
*/

$namaFoto = '';

if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    $extensi = strtolower(
        pathinfo(
            $foto,
            PATHINFO_EXTENSION
        )
    );

    $allowed = ['jpg','jpeg','png'];

    if(!in_array($extensi,$allowed)){

        echo "
        <script>
        alert('Format foto harus JPG, JPEG atau PNG');
        window.history.back();
        </script>
        ";

        exit;
    }

    $namaFoto = time().'_'.$foto;

    move_uploaded_file(
        $tmp,
        '../assets/uploads/'.$namaFoto
    );
}

/*
|--------------------------------------------------------------------------
| SIMPAN DATA
|--------------------------------------------------------------------------
*/

$query = mysqli_query($conn,"
INSERT INTO mahasiswa
(
    nim,
    nama,
    jurusan,
    foto,
    password,
    wajib_ganti_password
)
VALUES
(
    '$nim',
    '$nama',
    '$jurusan',
    '$namaFoto',
    '$password',
    '$wajib_ganti_password'
)
");

if($query){

    echo "
    <script>
    alert('Mahasiswa berhasil ditambahkan');
    window.location='index.php';
    </script>
    ";

}else{

    echo mysqli_error($conn);
}
?>