<?php
session_start();
include "../config/Database.php";

if(!isset($_SESSION['mahasiswa'])){
    header("Location: /dashboard/ganti_password.php");
    exit;
}

$id = $_SESSION['mahasiswa']['id'];

if(isset($_POST['simpan'])){

    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi    = $_POST['konfirmasi'];

    $query = mysqli_query($conn,"
        SELECT *
        FROM mahasiswa
        WHERE id='$id'
    ");

    $mhs = mysqli_fetch_assoc($query);

    if($password_lama != $mhs['password']){

        echo "
        <script>
        alert('Password lama salah');
        </script>
        ";

    }elseif($password_baru != $konfirmasi){

        echo "
        <script>
        alert('Konfirmasi password tidak cocok');
        </script>
        ";

    }else{

        mysqli_query($conn,"
            UPDATE mahasiswa
            SET password='$password_baru'
            WHERE id='$id'
        ");

        echo "
        <script>
        alert('Password berhasil diubah');
        window.location='mahasiswa.php';
        </script>
        ";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Ganti Password</title>

<style>

body{
    background:#0f172a;
    font-family:Arial;
    color:white;
    padding:40px;
}

.card{
    max-width:500px;
    margin:auto;
    background:#1e293b;
    padding:25px;
    border-radius:15px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    border-radius:8px;
}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:8px;
    cursor:pointer;
}

</style>

</head>
<body>

<div class="card">

<h2>Ganti Password</h2>

<form method="POST">

<label>Password Lama</label>
<input type="password" name="password_lama" required>

<label>Password Baru</label>
<input type="password" name="password_baru" required>

<label>Konfirmasi Password Baru</label>
<input type="password" name="konfirmasi" required>

<button type="submit" name="simpan">
Simpan Password
</button>

</form>

</div>

</body>
</html>