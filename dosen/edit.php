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

$id = (int)$_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM dosen WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

if(!$row){
    die("Data dosen tidak ditemukan");
}

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2 class="mb-4">
            Edit Dosen
        </h2>

        <form
            action="update.php"
            method="POST"
            enctype="multipart/form-data">

            <input
            type="hidden"
            name="id"
            value="<?= $row['id']; ?>">

            <input
            type="hidden"
            name="foto_lama"
            value="<?= $row['foto']; ?>">

            <!-- NIDN -->
            <div class="mb-3">

                <label class="form-label">
                    NIDN
                </label>

                <input
                type="text"
                name="nidn"
                class="form-control"
                value="<?= $row['nidn']; ?>"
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
                value="<?= $row['nama']; ?>"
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
                class="form-control"
                value="<?= $row['email']; ?>">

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

                        <option
                        value="<?= $m['id']; ?>"
                        <?= ($row['id_matkul'] == $m['id']) ? 'selected' : ''; ?>>

                            <?= $m['nama_matkul']; ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <!-- FOTO SAAT INI -->
            <div class="mb-3">

                <label class="form-label">
                    Foto Saat Ini
                </label>

                <br>

                <?php if(!empty($row['foto'])){ ?>

                    <img
                    src="../assets/uploads/<?= $row['foto']; ?>"
                    width="120"
                    height="120"
                    style="
                    object-fit:cover;
                    border-radius:10px;
                    border:1px solid #ddd;
                    ">

                <?php } else { ?>

                    <div style="
                    width:120px;
                    height:120px;
                    background:#ddd;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    border-radius:10px;
                    ">
                        No Image
                    </div>

                <?php } ?>

            </div>

            <!-- FOTO BARU -->
            <div class="mb-4">

                <label class="form-label">
                    Ganti Foto
                </label>

                <input
                type="file"
                name="foto"
                class="form-control"
                accept=".jpg,.jpeg,.png">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto.
                </small>

            </div>

            <div class="d-flex gap-2">

                <button
                type="submit"
                class="btn btn-warning">

                    Update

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