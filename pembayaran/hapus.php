<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

if (!isset($_GET['id'])) {

    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$cek = mysqli_query(
    $conn,
    "SELECT * FROM pembayaran WHERE id='$id'"
);

if (mysqli_num_rows($cek) == 0) {

    echo "
    <script>
    alert('Data tidak ditemukan');
    window.location='index.php';
    </script>
    ";
    exit;
}

$hapus = mysqli_query(
    $conn,
    "DELETE FROM pembayaran WHERE id='$id'"
);

if ($hapus) {

    echo "
    <script>
    alert('Data pembayaran berhasil dihapus');
    window.location='index.php';
    </script>
    ";

} else {

    echo "
    <script>
    alert('Gagal menghapus data');
    window.location='index.php';
    </script>
    ";

}
?>