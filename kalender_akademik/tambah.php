<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

if(isset($_POST['simpan'])){

    $kegiatan = mysqli_real_escape_string(
        $conn,
        $_POST['kegiatan']
    );

    $deskripsi = mysqli_real_escape_string(
        $conn,
        $_POST['deskripsi']
    );

    $tanggal_mulai = $_POST['tanggal_mulai'];

    $tanggal_selesai = $_POST['tanggal_selesai'];

    mysqli_query($conn, "

    INSERT INTO kalender_akademik
    (
        kegiatan,
        deskripsi,
        tanggal_mulai,
        tanggal_selesai
    )

    VALUES
    (
        '$kegiatan',
        '$deskripsi',
        '$tanggal_mulai',
        '$tanggal_selesai'
    )

    ");

    header("Location: index.php");
    exit;
}

?>

<?php include '../layouts/header.php'; ?>

<?php include '../layouts/sidebar.php'; ?>

<div class="main">

```
<h1 class="mb-4">
    Tambah Agenda Akademik
</h1>

<div class="card-modern">

    <form method="POST">

        <div class="mb-3">

            <label>Kegiatan</label>

            <input
            type="text"
            name="kegiatan"
            class="form-control"
            required>

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea
            name="deskripsi"
            class="form-control"
            rows="4"></textarea>

        </div>

        <div class="mb-3">

            <label>Tanggal Mulai</label>

            <input
            type="date"
            name="tanggal_mulai"
            class="form-control"
            required>

        </div>

        <div class="mb-3">

            <label>Tanggal Selesai</label>

            <input
            type="date"
            name="tanggal_selesai"
            class="form-control"
            required>

        </div>

        <button
        type="submit"
        name="simpan"
        class="btn btn-success">

            Simpan

        </button>

        <a href="index.php"
        class="btn btn-secondary">

            Kembali

        </a>

    </form>

</div>
```

</div>

<?php include '../layouts/footer.php'; ?>
