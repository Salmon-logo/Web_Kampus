<?php

include '../config/Database.php';

// ================= DATA =================

$id        = $_POST['id'];
$nim       = $_POST['nim'];
$nama      = $_POST['nama'];
$jurusan   = $_POST['jurusan'];

$fotoLama  = $_POST['foto_lama'];


// ================= FOTO =================

// default pakai foto lama
$namaFoto = $fotoLama;


// cek jika upload foto baru
if($_FILES['foto']['name'] != ''){

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    // ambil ekstensi
    $extensi = strtolower(pathinfo($foto, PATHINFO_EXTENSION));

    // format diizinkan
    $allowed = ['jpg', 'jpeg', 'png'];

    // validasi format
    if(!in_array($extensi, $allowed)){

        echo "
        <script>
            alert('Format foto harus JPG, JPEG, PNG');
            window.history.back();
        </script>
        ";

        exit;
    }

    // nama unik
    $namaFoto = time() . '-' . $foto;

    // upload foto baru
    move_uploaded_file(
        $tmp,
        '../assets/uploads/' . $namaFoto
    );

    // hapus foto lama
    if($fotoLama != '' && file_exists('../assets/uploads/' . $fotoLama)){

        unlink('../assets/uploads/' . $fotoLama);

    }

}


// ================= UPDATE DATABASE =================

$query = mysqli_query($conn,

"UPDATE mahasiswa SET

nim='$nim',
nama='$nama',
jurusan='$jurusan',
foto='$namaFoto'

WHERE id='$id'"

);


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