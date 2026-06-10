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
        dosen.*,
        matkul.nama_matkul

        FROM dosen

        LEFT JOIN matkul
        ON dosen.id_matkul = matkul.id

        WHERE

        dosen.nama LIKE '%$search%'

        OR dosen.nidn LIKE '%$search%'

        OR dosen.email LIKE '%$search%'

        OR matkul.nama_matkul LIKE '%$search%'

        ORDER BY dosen.nama ASC

    ");

}else{

    $data = mysqli_query($conn, "

        SELECT
        dosen.*,
        matkul.nama_matkul

        FROM dosen

        LEFT JOIN matkul
        ON dosen.id_matkul = matkul.id

        ORDER BY dosen.nama ASC

    ");

}

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Data Dosen</h1>

        <div class="d-flex gap-2">

            <a href="../dashboard/index.php"
            class="btn btn-secondary">
                Kembali Dashboard
            </a>

            <a href="tambah.php"
            class="btn btn-primary">
                + Tambah Dosen
            </a>

        </div>

    </div>

    <form method="GET" class="mb-4">

        <div class="input-group">

            <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari NIDN, Nama Dosen, Email, Mata Kuliah..."
            value="<?= $search; ?>">

            <button
            type="submit"
            class="btn btn-primary">

                Search

            </button>

        </div>

    </form>

    <div class="card-modern">

        <table class="table table-dark table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>NIDN</th>
                    <th>Nama Dosen</th>
                    <th>Email</th>
                    <th>Mata Kuliah</th>
                    <th>Foto</th>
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

                    <td><?= $row['nidn']; ?></td>

                    <td><?= $row['nama']; ?></td>

                    <td><?= $row['email']; ?></td>

                    <td>
                        <?= $row['nama_matkul'] ?? '-'; ?>
                    </td>

                    <td>

                    <?php if(!empty($row['foto'])){ ?>

                        <img
                        src="../assets/uploads/<?= $row['foto']; ?>"
                        width="80"
                        height="80"
                        style="
                        object-fit:cover;
                        border-radius:10px;
                        border:2px solid #444;
                        ">

                    <?php } else { ?>

                        <div style="
                        width:80px;
                        height:80px;
                        background:#333;
                        color:#fff;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        border-radius:10px;
                        ">

                            No Image

                        </div>

                    <?php } ?>

                    </td>

                    <td>

                        <a
                        href="edit.php?id=<?= $row['id']; ?>"
                        class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a
                        href="hapus.php?id=<?= $row['id']; ?>"
                        onclick="return confirm('Yakin ingin menghapus data dosen ini?')"
                        class="btn btn-danger btn-sm">

                            Hapus

                        </a>

                    </td>

                </tr>

            <?php } ?>

            <?php if(mysqli_num_rows($data) == 0){ ?>

                <tr>

                    <td colspan="7" class="text-center">

                        Data dosen belum tersedia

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