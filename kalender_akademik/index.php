<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

$data = mysqli_query($conn, "

SELECT *

FROM kalender_akademik

ORDER BY tanggal_mulai ASC

");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="d-flex justify-content-between mb-4">

        <h1>Kalender Akademik</h1>

        <a href="tambah.php"
        class="btn btn-success">

            Tambah Agenda

        </a>

    </div>

    <div class="card-modern">

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Kegiatan</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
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

                    <td><?= $row['kegiatan']; ?></td>

                    <td><?= $row['tanggal_mulai']; ?></td>

                    <td><?= $row['tanggal_selesai']; ?></td>

                    <td>

                        <a href="edit.php?id=<?= $row['id']; ?>"
                        class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a href="hapus.php?id=<?= $row['id']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus data?')">

                            Hapus

                        </a>

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include '../layouts/footer.php'; ?>