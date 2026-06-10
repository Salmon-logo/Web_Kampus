<?php
session_start();
include '../config/Database.php';

/* =========================
   CEK LOGIN ADMIN
========================= */
if (!isset($_SESSION['admin']) || $_SESSION['admin']['role'] != "admin") {
    header("Location: ../auth/login.php");
    exit;
}

/* =========================
   AMBIL ID
========================= */
$id = $_GET['id'] ?? null;

if ($id) {

    $id = mysqli_real_escape_string($conn, $id);

    /* OPTIONAL: kalau ada relasi (krs / pengajaran), bisa dicek dulu */
    // mysqli_query($conn, "DELETE FROM pengajaran WHERE matkul_id='$id'");

    /* HAPUS DATA MATA KULIAH */
    $query = mysqli_query($conn, "
        DELETE FROM matkul
        WHERE id='$id'
    ");

    if ($query) {
        header("Location: index.php?msg=hapus_sukses");
        exit;
    } else {
        echo "❌ Gagal menghapus data mata kuliah";
    }

} else {
    header("Location: index.php");
    exit;
}