<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

$id = (int)$_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM kalender_akademik WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

if(!$row){
    header("Location: index.php");
    exit;
}

if(isset($_POST['update'])){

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

    UPDATE kalender_akademik

    SET

    kegiatan='$kegiatan',
    deskripsi='$deskripsi',
    tanggal_mulai='$tanggal_mulai',
    tanggal_selesai='$tanggal_selesai'

    WHERE id='$id'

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

    Edit Agenda Akademik

</h1>

<div class="card-modern">

    <form method="POST">

        <div class="mb-3">

            <label>Kegiatan</label>

            <input
            type="text"
            name="kegiatan"
            class="form-control"
            value="<?= $row['kegiatan']; ?>"
            required>

        </div>

        <div class="mb-3">

            <label>Deskripsi</label>

            <textarea
            name="deskripsi"
            class="form-control"
            rows="4"><?= $row['deskripsi']; ?></textarea>

        </div>

        <div class="mb-3">

            <label>Tanggal Mulai</label>

            <input
            type="date"
            name="tanggal_mulai"
            class="form-control"
            value="<?= $row['tanggal_mulai']; ?>"
            required>

        </div>

        <div class="mb-3">

            <label>Tanggal Selesai</label>

            <input
            type="date"
            name="tanggal_selesai"
            class="form-control"
            value="<?= $row['tanggal_selesai']; ?>"
            required>

        </div>

        <button
        type="submit"
        name="update"
        class="btn btn-warning">

            Update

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
