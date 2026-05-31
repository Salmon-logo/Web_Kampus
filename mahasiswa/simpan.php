<?php

include '../config/Database.php';

// ================= AMBIL DATA =================

$nim      = $_POST['nim'];
$nama     = $_POST['nama'];
$jurusan  = $_POST['jurusan'];


// ================= FOTO =================

$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];


// cek apakah foto dipilih
if($foto != ''){

    // ambil ekstensi file
    $extensi = strtolower(pathinfo($foto, PATHINFO_EXTENSION));

    // format yang diizinkan
    $allowed = ['jpg', 'jpeg', 'png'];

    // validasi format
    if(!in_array($extensi, $allowed)){

        echo "
        <script>
            alert('Format foto harus JPG, JPEG, atau PNG');
            window.history.back();
        </script>
        ";

        exit;
    }

    // nama unik file
    $namaFoto = time() . '-' . $foto;

    // lokasi upload
    $upload = '../assets/uploads/' . $namaFoto;

    // upload file
    move_uploaded_file($tmp, $upload);

}else{

    // jika tidak upload foto
    $namaFoto = '';

}


// ================= SIMPAN DATABASE =================

$query = mysqli_query($conn, "

    INSERT INTO mahasiswa
    (
        nim,
        nama,
        jurusan,
        foto
    )

    VALUES
    (
        '$nim',
        '$nama',
        '$jurusan',
        '$namaFoto'
    )

");


// ================= HASIL =================

if($query){

    echo "
    <script>
        alert('Data mahasiswa berhasil disimpan');
        window.location='index.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Gagal simpan data');
        window.history.back();
    </script>
    ";

}
$query = mysqli_query($conn, "

INSERT INTO mahasiswa
(
    nim,
    nama,
    jurusan,
    foto
)

VALUES
(
    '$nim',
    '$nama',
    '$jurusan',
    '$namaFoto'
)

");