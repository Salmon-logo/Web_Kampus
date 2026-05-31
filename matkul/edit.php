<?php

include '../config/Database.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM matkul
WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2>Edit Mata Kuliah</h2>

        <form action="update.php" method="POST">

            <input type="hidden"
            name="id"
            value="<?= $row['id']; ?>">

            <div class="mb-3">

                <label>Kode Mata Kuliah</label>

                <input type="text"
                name="kode_matkul"
                class="form-control"
                value="<?= $row['kode_matkul']; ?>">

            </div>

            <div class="mb-3">

                <label>Nama Mata Kuliah</label>

                <input type="text"
                name="nama_matkul"
                class="form-control"
                value="<?= $row['nama_matkul']; ?>">

            </div>

            <div class="mb-3">

                <label>SKS</label>

                <input type="number"
                name="sks"
                class="form-control"
                value="<?= $row['sks']; ?>">

            </div>

            <button class="btn btn-warning">

                Update

            </button>

        </form>

    </div>

</div>

</body>
</html>