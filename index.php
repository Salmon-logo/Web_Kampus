<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['admin'])) {

    $role = $_SESSION['admin']['role'];

    if ($role == "admin") {
        header("Location: dashboard/");
        exit;
    }

    elseif ($role == "dosen") {
        header("Location: dashboard/dosen.php");
        exit;
    }

    elseif ($role == "mahasiswa") {
        header("Location: dashboard/mahasiswa.php");
        exit;
    }

} else {
    header("Location: auth/login.php");
    exit;
}