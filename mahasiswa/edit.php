<?php

include '../config/Database.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM mahasiswa
WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2 class="mb-4">
            Edit Mahasiswa
        </h2>

        <form action="update.php"
        method="POST"
        enctype="multipart/form-data">

            <!-- ID -->
            <input type="hidden"
            name="id"
            value="<?= $row['id']; ?>">

            <!-- FOTO LAMA -->
            <input type="hidden"
            name="foto_lama"
            value="<?= $row['foto']; ?>">

            <!-- NIM -->
            <div class="mb-3">

                <label>NIM</label>

                <input type="text"
                name="nim"
                class="form-control"
                value="<?= $row['nim']; ?>">

            </div>

            <!-- NAMA -->
            <div class="mb-3">

                <label>Nama</label>

                <input type="text"
                name="nama"
                class="form-control"
                value="<?= $row['nama']; ?>">

            </div>

            <!-- JURUSAN -->
            <div class="mb-3">

                <label>Jurusan</label>

                <input type="text"
                name="jurusan"
                class="form-control"
                value="<?= $row['jurusan']; ?>">

            </div>

            <!-- FOTO LAMA -->
            <div class="mb-3">

                <label>Foto Saat Ini</label><br>

                <img src="../assets/uploads/<?= $row['foto']; ?>"
                width="120"
                style="border-radius:10px;
                object-fit:cover;">

            </div>

            <!-- UPLOAD FOTO BARU -->
            <div class="mb-4">

                <label>Ganti Foto</label>

                <input type="file"
                name="foto"
                class="form-control">

                <small>
                    Kosongkan jika tidak ingin mengganti foto
                </small>

            </div>

            <button class="btn btn-warning">
                Update
            </button>

        </form>

    </div>

</div>

</body>
</html>