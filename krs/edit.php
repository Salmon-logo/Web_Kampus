<?php

include '../config/Database.php';
include '../classes/Krs.php';

$krs = new Krs($conn);

$id = $_GET['id'];

$row = $krs->edit($id);

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2>Edit Nilai KRS</h2>

        <form action="update.php" method="POST">

            <input
            type="hidden"
            name="id"
            value="<?= $row['id']; ?>">

            <div class="mb-3">

                <label>NIM</label>

                <input
                type="text"
                class="form-control"
                value="<?= htmlspecialchars($row['nim']); ?>"
                readonly>

            </div>

            <div class="mb-3">

                <label>Mahasiswa</label>

                <input
                type="text"
                class="form-control"
                value="<?= htmlspecialchars($row['nama']); ?>"
                readonly>

            </div>

            <div class="mb-3">

                <label>Mata Kuliah</label>

                <input
                type="text"
                class="form-control"
                value="<?= htmlspecialchars($row['nama_matkul']); ?>"
                readonly>

            </div>

            <div class="mb-3">

                <label>Nilai</label>

                <select
                name="nilai"
                class="form-control"
                required>

                    <option value="A" <?= ($row['nilai']=='A') ? 'selected' : ''; ?>>A</option>
                    <option value="A-" <?= ($row['nilai']=='A-') ? 'selected' : ''; ?>>A-</option>
                    <option value="B+" <?= ($row['nilai']=='B+') ? 'selected' : ''; ?>>B+</option>
                    <option value="B" <?= ($row['nilai']=='B') ? 'selected' : ''; ?>>B</option>
                    <option value="B-" <?= ($row['nilai']=='B-') ? 'selected' : ''; ?>>B-</option>
                    <option value="C+" <?= ($row['nilai']=='C+') ? 'selected' : ''; ?>>C+</option>
                    <option value="C" <?= ($row['nilai']=='C') ? 'selected' : ''; ?>>C</option>
                    <option value="D" <?= ($row['nilai']=='D') ? 'selected' : ''; ?>>D</option>
                    <option value="E" <?= ($row['nilai']=='E') ? 'selected' : ''; ?>>E</option>

                </select>

            </div>

            <button
            type="submit"
            class="btn btn-warning">

                Update Nilai

            </button>

            <a href="index.php"
            class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

<?php include '../layouts/footer.php'; ?>