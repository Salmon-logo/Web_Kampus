<?php

include '../config/Database.php';

$id = $_GET['id'];

$data = mysqli_query($conn,

"SELECT * FROM dosen
WHERE id='$id'"

);

$row = mysqli_fetch_assoc($data);

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2 class="mb-4">
            Edit Dosen
        </h2>

        <form action="update.php" method="POST">

            <!-- ID -->
            <input type="hidden"
            name="id"
            value="<?= $row['id']; ?>">

            <!-- NIDN -->
            <div class="mb-3">

                <label>NIDN</label>

                <input
                type="text"
                name="nidn"
                class="form-control"
                value="<?= $row['nidn']; ?>"
                required>

            </div>

            <!-- NAMA -->
            <div class="mb-3">

                <label>Nama</label>

                <input
                type="text"
                name="nama"
                class="form-control"
                value="<?= $row['nama']; ?>"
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

                        <option
                        value="<?= $m['id']; ?>"

                        <?php
                        if($row['id_matkul'] == $m['id']){
                            echo "selected";
                        }
                        ?>>

                            <?= $m['nama_matkul']; ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <!-- BUTTON -->
            <button class="btn btn-warning">

                Update

            </button>

        </form>

    </div>

</div>

</body>
</html>