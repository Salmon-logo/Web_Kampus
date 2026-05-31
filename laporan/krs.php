<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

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

ORDER BY mahasiswa.nama ASC

");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Laporan KRS</h1>

        <div>

            <a href="index.php"
            class="btn btn-secondary">

                Kembali

            </a>

            <button
            onclick="window.print()"
            class="btn btn-success">

                Print

            </button>

        </div>

    </div>

    <div class="card-modern p-3">

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>No</th>
                    <th>NIM</th>
                    <th>Mahasiswa</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>SKS</th>
                    <th>Nilai</th>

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

                    <td><?= $row['nama_dosen']; ?></td>

                    <td><?= $row['sks']; ?></td>

                    <td><?= $row['nilai']; ?></td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<style>

@media print{

    .sidebar,
    .btn,
    footer,
    .navbar{

        display:none !important;

    }

    .main{

        width:100%;
        margin:0;
        padding:0;

    }

    .card-modern{

        border:none !important;
        box-shadow:none !important;

    }

}

</style>

<?php include '../layouts/footer.php'; ?>

</body>
</html>