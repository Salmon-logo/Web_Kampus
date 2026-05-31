<?php

include '../config/Database.php';

$mahasiswa = mysqli_query($conn,"
SELECT *
FROM mahasiswa
ORDER BY nama ASC
");

$matkul = mysqli_query($conn,"
SELECT *
FROM matkul
ORDER BY nama_matkul ASC
");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>Tambah KRS</h2>

            <a href="index.php"
            class="btn btn-secondary">

                Kembali

            </a>

        </div>

        <form action="simpan.php" method="POST">

            <!-- MAHASISWA -->

            <div class="mb-3">

                <label class="form-label">

                    Mahasiswa

                </label>

                <select
                name="mahasiswa_id"
                class="form-control"
                required>

                    <option value="">
                        -- Pilih Mahasiswa --
                    </option>

                    <?php while($m = mysqli_fetch_assoc($mahasiswa)){ ?>

                    <option value="<?= $m['id']; ?>">

                        <?= htmlspecialchars($m['nim']); ?>
                        -
                        <?= htmlspecialchars($m['nama']); ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <!-- MATA KULIAH -->

            <div class="mb-3">

                <label class="form-label">

                    Mata Kuliah

                </label>

                <select
                name="matkul_id"
                class="form-control"
                required>

                    <option value="">
                        -- Pilih Mata Kuliah --
                    </option>

                    <?php while($mk = mysqli_fetch_assoc($matkul)){ ?>

                    <option value="<?= $mk['id']; ?>">

                        <?= htmlspecialchars($mk['kode_matkul']); ?>
                        -
                        <?= htmlspecialchars($mk['nama_matkul']); ?>

                        (<?= $mk['sks']; ?> SKS)

                    </option>

                    <?php } ?>

                </select>

            </div>

            <!-- NILAI -->

            <div class="mb-3">

                <label class="form-label">

                    Nilai

                </label>

                <select
                name="nilai"
                class="form-control">

                    <option value="">
                        Belum Ada Nilai
                    </option>

                    <option value="A">A</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B">B</option>
                    <option value="B-">B-</option>
                    <option value="C+">C+</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>

                </select>

            </div>

            <button
            type="submit"
            class="btn btn-primary">

                Simpan KRS

            </button>

        </form>

    </div>

</div>

<?php include '../layouts/footer.php'; ?>