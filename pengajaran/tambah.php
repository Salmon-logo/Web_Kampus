<?php

include '../config/Database.php';

$dosen = mysqli_query($conn,
"SELECT * FROM dosen");

$matkul = mysqli_query($conn,
"SELECT * FROM matkul");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2 class="mb-4">
            Tambah Pengajaran
        </h2>

        <form action="simpan.php" method="POST">

            <div class="mb-3">

                <label>Dosen</label>

                <select
                name="dosen_id"
                class="form-control">

                    <?php
                    while($d = mysqli_fetch_assoc($dosen)){
                    ?>

                    <option
                    value="<?= $d['id']; ?>">

                    <?= $d['nama']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">

                <label>Mata Kuliah</label>

                <select
                name="matkul_id"
                class="form-control">

                    <?php
                    while($m = mysqli_fetch_assoc($matkul)){
                    ?>

                    <option
                    value="<?= $m['id']; ?>">

                    <?= $m['nama_matkul']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">

                <label>Hari</label>

                <input type="text"
                name="hari"
                class="form-control">

            </div>

            <div class="mb-3">

                <label>Jam</label>

                <input type="text"
                name="jam"
                class="form-control">

            </div>

            <div class="mb-3">

                <label>Ruangan</label>

                <input type="text"
                name="ruangan"
                class="form-control">

            </div>

            <button class="btn btn-primary">

                Simpan

            </button>

        </form>

    </div>

</div>

</body>
</html>