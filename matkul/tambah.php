<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2 class="mb-4">
            Tambah Mata Kuliah
        </h2>

        <form action="simpan.php" method="POST">

            <div class="mb-3">

                <label>Kode Mata Kuliah</label>

                <input type="text"
                name="kode_matkul"
                class="form-control">

            </div>

            <div class="mb-3">

                <label>Nama Mata Kuliah</label>

                <input type="text"
                name="id"
                class="form-control">

            </div>

            <div class="mb-3">

                <label>SKS</label>

                <input type="number"
                name="sks"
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