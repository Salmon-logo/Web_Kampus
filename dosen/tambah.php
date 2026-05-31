<?php

include '../config/Database.php';

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2 class="mb-4">
            Tambah Dosen
        </h2>

        <form action="simpan.php" method="POST">

            <!-- NIDN -->
            <div class="mb-3">

                <label>NIDN</label>

                <input
                type="text"
                name="nidn"
                class="form-control"
                required>

            </div>

            <!-- NAMA -->
            <div class="mb-3">

                <label>Nama</label>

                <input
                type="text"
                name="nama"
                class="form-control"
                required>

            </div>

            <!-- MATA KULIAH -->
            <div class="mb-3">

                <label>Mata Kuliah</label>

                <select
                name="id_matkul"
                class="form-control"
                required>

                    <option value="">
                        -- Pilih Mata Kuliah --
                    </option>

                    <?php

                    $matkul = mysqli_query($conn,
                    "SELECT * FROM matkul");

                    while($m = mysqli_fetch_assoc($matkul)){

                    ?>

                        <option value="<?= $m['id']; ?>">

                            <?= $m['nama_matkul']; ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <!-- BUTTON -->
            <button class="btn btn-primary">

                Simpan

            </button>

        </form>

    </div>

</div>

</body>
</html>