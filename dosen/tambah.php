<?php

session_start();

if(
    !isset($_SESSION['admin']) ||
    $_SESSION['admin']['role'] != 'admin'
){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2 class="mb-4">
            Tambah Dosen
        </h2>

        <form
            action="simpan.php"
            method="POST"
            enctype="multipart/form-data">

            <!-- NIDN -->
            <div class="mb-3">

                <label class="form-label">
                    NIDN
                </label>

                <input
                    type="text"
                    name="nidn"
                    class="form-control"
                    required>

            </div>

            <!-- NAMA -->
            <div class="mb-3">

                <label class="form-label">
                    Nama Dosen
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    required>

            </div>

            <!-- EMAIL -->
            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control">

            </div>

            <!-- MATA KULIAH -->
            <div class="mb-3">

                <label class="form-label">
                    Mata Kuliah
                </label>

                <select
                    name="id_matkul"
                    class="form-control"
                    required>

                    <option value="">
                        -- Pilih Mata Kuliah --
                    </option>

                    <?php

                    $matkul = mysqli_query(
                        $conn,
                        "SELECT * FROM matkul ORDER BY nama_matkul ASC"
                    );

                    while($m = mysqli_fetch_assoc($matkul)){

                    ?>

                        <option value="<?= $m['id']; ?>">

                            <?= $m['nama_matkul']; ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <!-- FOTO -->
            <div class="mb-3">

                <label class="form-label">
                    Foto
                </label>

                <input
                    type="file"
                    name="foto"
                    class="form-control"
                    accept=".jpg,.jpeg,.png">

            </div>

            <div class="d-flex gap-2">

                <button
                    type="submit"
                    class="btn btn-primary">

                    Simpan

                </button>

                <a
                    href="index.php"
                    class="btn btn-secondary">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

<?php include '../layouts/footer.php'; ?>

</body>
</html>