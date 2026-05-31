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
mahasiswa.jurusan,

matkul.nama_matkul,
matkul.sks,

(
    SELECT COALESCE(SUM(mk.sks),0)
    FROM krs k
    LEFT JOIN matkul mk
    ON k.matkul_id = mk.id
    WHERE k.mahasiswa_id = mahasiswa.id
) AS jumlah_sks

FROM krs

LEFT JOIN mahasiswa
ON krs.mahasiswa_id = mahasiswa.id

LEFT JOIN matkul
ON krs.matkul_id = matkul.id

ORDER BY mahasiswa.nama ASC

");

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Laporan Mahasiswa</h1>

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
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Mata Kuliah</th>
                    <th>SKS MK</th>
                    <th>Total SKS</th>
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

                    <td><?= $row['jurusan']; ?></td>

                    <td><?= $row['nama_matkul']; ?></td>

                    <td><?= $row['sks']; ?> SKS</td>

                    <td>

                        <span class="badge bg-info">

                            <?= $row['jumlah_sks']; ?> SKS

                        </span>

                    </td>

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