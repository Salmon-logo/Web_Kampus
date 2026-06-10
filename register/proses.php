<?php

include '../config/Database.php';

$username   = mysqli_real_escape_string($conn,$_POST['username']);
$password   = $_POST['password'];
$konfirmasi = $_POST['konfirmasi'];

if($password != $konfirmasi){

    echo "
    <script>
    alert('Konfirmasi password tidak sama');
    history.back();
    </script>
    ";
    exit;
}

$cek = mysqli_query(
    $conn,
    "SELECT * FROM admin WHERE username='$username'"
);

if(mysqli_num_rows($cek) > 0){

    echo "
    <script>
    alert('Username sudah digunakan');
    history.back();
    </script>
    ";
    exit;
}

$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

mysqli_query(

    $conn,

    "INSERT INTO admin
    (
        username,
        password,
        role
    )
    VALUES
    (
        '$username',
        '$passwordHash',
        'mahasiswa'
    )"

);

echo "
<script>
alert('Registrasi berhasil');
window.location='../auth/login.php';
</script>
";