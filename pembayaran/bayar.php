<?php

include '../config/Database.php';

$mahasiswa = mysqli_query($conn,
"SELECT * FROM mahasiswa");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2 class="mb-4">
            Pembayaran Mahasiswa
        </h2>

        <form action="simpan.php" method="POST">

            <div class="mb-3">

                <label>Mahasiswa</label>

                <select
                name="mahasiswa_id"
                class="form-control">

                    <option>Pilih Mahasiswa</option>

                    <?php
                    while($m = mysqli_fetch_assoc($mahasiswa)){
                    ?>

                    <option
                    value="<?= $m['id']; ?>">

                    <?= $m['nama']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">

                <label>Tanggal</label>

                <input type="date"
                name="tanggal"
                class="form-control">

            </div>

            <div class="mb-3">

    <label>Nominal Pembayaran</label>

    <select
    name="nominal"
    class="form-control">

        <option value="500000">
            Rp.500.000
        </option>

        <option value="1000000">
            Rp.1.000.000
        </option>

        <option value="1500000">
            Rp.1.500.000
        </option>

        <option value="2000000">
            Rp.2.000.000
        </option>

    </select>

</div>

            <div class="mb-3">

                <label>Status</label>

                <select
                name="status"
                class="form-control">

                    <option value="Lunas">
                        Lunas
                    </option>

                    <option value="Belum">
                        Belum
                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                Simpan Pembayaran

            </button>

        </form>

    </div>

</div>

</body>
</html>