<?php

include '../config/Database.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "

SELECT pembayaran.*,
mahasiswa.nama

FROM pembayaran

JOIN mahasiswa
ON pembayaran.mahasiswa_id = mahasiswa.id

WHERE pembayaran.id='$id'

");

$row = mysqli_fetch_assoc($data);

$mahasiswa = mysqli_query($conn,
"SELECT * FROM mahasiswa");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2>Edit Pembayaran</h2>

        <form action="update.php" method="POST">

            <input
            type="hidden"
            name="id"
            value="<?= $row['id']; ?>">

            <div class="mb-3">

                <label>Mahasiswa</label>

                <select
                name="mahasiswa_id"
                class="form-control">

                    <?php
                    while($m = mysqli_fetch_assoc($mahasiswa)){
                    ?>

                    <option
                    value="<?= $m['id']; ?>"

                    <?= ($row['mahasiswa_id']==$m['id']) ? 'selected' : ''; ?>>

                        <?= $m['nama']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">

                <label>Tanggal</label>

                <input
                type="date"
                name="tanggal"
                class="form-control"
                value="<?= $row['tanggal']; ?>">

            </div>

            <div class="mb-3">

                <label>Nominal</label>

                <input
                type="number"
                name="nominal"
                class="form-control"
                value="<?= $row['nominal']; ?>">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                name="status"
                class="form-control">

                    <option value="Lunas"
                    <?= ($row['status']=='Lunas') ? 'selected' : ''; ?>>
                        Lunas
                    </option>

                    <option value="Belum"
                    <?= ($row['status']=='Belum') ? 'selected' : ''; ?>>
                        Belum
                    </option>

                </select>

            </div>

            <button
            type="submit"
            class="btn btn-warning">

                Update

            </button>

            <a href="index.php"
            class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

<?php include '../layouts/footer.php'; ?>