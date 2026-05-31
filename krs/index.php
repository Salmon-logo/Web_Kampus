<?php

session_start();

if(
    !isset($_SESSION['admin']) ||
    $_SESSION['admin']['role'] != "admin"
){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

$search = "";

if(isset($_GET['search'])){

    $search = mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );

    $data = mysqli_query($conn, "

    SELECT

    krs.id,
    krs.nilai,

    mahasiswa.nim,
    mahasiswa.nama,

    matkul.nama_matkul,
    matkul.sks,

    dosen.nama AS nama_dosen

    FROM krs

    LEFT JOIN mahasiswa
    ON krs.mahasiswa_id = mahasiswa.id

    LEFT JOIN matkul
    ON krs.matkul_id = matkul.id

    LEFT JOIN dosen
    ON dosen.id_matkul = matkul.id

    WHERE

    mahasiswa.nama LIKE '%$search%'

    OR mahasiswa.nim LIKE '%$search%'

    OR matkul.nama_matkul LIKE '%$search%'

    ORDER BY krs.id DESC

    ");

}else{

    $data = mysqli_query($conn, "

    SELECT

    krs.id,
    krs.nilai,

    mahasiswa.nim,
    mahasiswa.nama,

    matkul.nama_matkul,
    matkul.sks,

    dosen.nama AS nama_dosen

    FROM krs

    LEFT JOIN mahasiswa
    ON krs.mahasiswa_id = mahasiswa.id

    LEFT JOIN matkul
    ON krs.matkul_id = matkul.id

    LEFT JOIN dosen
    ON dosen.id_matkul = matkul.id

    ORDER BY krs.id DESC

    ");

}

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Data KRS</h1>

        <div class="d-flex gap-2">

            <a href="../dashboard/index.php"
            class="btn btn-secondary">

                Kembali Dashboard

            </a>

            <a href="tambah.php"
            class="btn btn-primary">

                + Tambah KRS

            </a>

        </div>

    </div>

    <!-- SEARCH -->

    <form method="GET" class="mb-4">

        <div class="input-group">

            <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari Mahasiswa atau Mata Kuliah..."
            value="<?= $search; ?>">

            <button
            class="btn btn-primary">

                Search

            </button>

        </div>

    </form>

    <!-- TABLE -->

    <div class="card-modern">

        <table class="table table-dark table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>NIM</th>
                    <th>Mahasiswa</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>SKS</th>
                    <th>Nilai</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $no = 1;

            while($row = mysqli_fetch_assoc($data)){

            ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $row['nim']; ?></td>

                    <td><?= $row['nama']; ?></td>

                    <td><?= $row['nama_matkul']; ?></td>

                    <td>

                        <?= $row['nama_dosen'] ?? '-'; ?>

                    </td>

                    <td>

                        <?= $row['sks']; ?> SKS

                    </td>

                    <td>

                        <span class="badge bg-success">

                            <?= $row['nilai']; ?>

                        </span>

                    </td>

                    <td>

                        <a
                        href="edit.php?id=<?= $row['id']; ?>"
                        class="btn btn-warning btn-sm">

                            Edit Nilai

                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include '../layouts/footer.php'; ?>

</body>
</html>