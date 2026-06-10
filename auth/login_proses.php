<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config/Database.php";

if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header("Location: login.php");
    exit;
}

$username = mysqli_real_escape_string(
    $conn,
    trim($_POST['username'])
);

$password = trim($_POST['password']);

/* =====================================
   LOGIN ADMIN
===================================== */

$qAdmin = mysqli_query($conn, "
    SELECT *
    FROM admin
    WHERE username='$username'
    LIMIT 1
");

if (!$qAdmin) {
    die(mysqli_error($conn));
}

if (mysqli_num_rows($qAdmin) > 0) {

    $admin = mysqli_fetch_assoc($qAdmin);

    if (password_verify($password, $admin['password'])) {

        $_SESSION['admin'] = [
            'id'       => $admin['id'],
            'username' => $admin['username'],
            'role'     => 'admin'
        ];

        header("Location: ../dashboard/index.php");
        exit;
    }
}

/* =====================================
   LOGIN DOSEN
===================================== */

$Dosen = mysqli_query($conn, "
    SELECT *
    FROM dosen
    WHERE nidn='$username'
    LIMIT 1
");

if (!$Dosen) {
    die(mysqli_error($conn));
}

if (mysqli_num_rows($Dosen) > 0) {

    $dosen = mysqli_fetch_assoc($Dosen);

    if (password_verify($password, $dosen['password'])) {

        $_SESSION['admin'] = [
            'id'       => $dosen['id'],
            'username' => $dosen['nama'],
            'role'     => 'dosen'
        ];

        if ($dosen['Wajib_ganti_password'] == 1) {

            header("Location: ../dashboard/ganti_password.php");
            exit;
        }

        header("Location: ../dashboard/dosen.php");
        exit;
    }
}

/* =====================================
   LOGIN MAHASISWA
===================================== */

$Mhs = mysqli_query($conn, "
    SELECT *
    FROM mahasiswa
    WHERE nim='$username'
    LIMIT 1
");

if (!$Mhs) {
    die(mysqli_error($conn));
}

if (mysqli_num_rows($Mhs) > 0) {

    $mhs = mysqli_fetch_assoc($Mhs);

    if (password_verify($password, $mhs['password'])) {

        $_SESSION['mahasiswa'] = [
            'id'      => $mhs['id'],
            'nim'     => $mhs['nim'],
            'nama'    => $mhs['nama'],
            'jurusan' => $mhs['jurusan'],
            'foto'    => $mhs['foto']
        ];

        if ($mhs['Wajib_ganti_password'] == 1) {

            header("Location: ../dashboard/ganti_password.php");
            exit;
        }

        header("Location: ../dashboard/mahasiswa.php");
        exit;
    }
}

/* =====================================
   LOGIN GAGAL
===================================== */

echo "
<script>
alert('Username atau Password Salah');
window.location='login.php';
</script>
";

?>