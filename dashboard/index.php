<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

/*
|--------------------------------------------------------------------------
| Statistik Dashboard
|--------------------------------------------------------------------------
*/

$mahasiswa = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM mahasiswa")
);

$dosen = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM dosen")
);

$matkul = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM matkul")
);

$krs = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM krs")
);

$jadwal = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM pengajaran")
);

/*
|--------------------------------------------------------------------------
| Jadwal Hari Ini
|--------------------------------------------------------------------------
*/

$hariInggris = date('l');

$hariMap = [

    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu',
    'Sunday'    => 'Minggu'

];

$hari = $hariMap[$hariInggris];

$jadwalHariIni = mysqli_query($conn, "

SELECT

pengajaran.*,

dosen.nama AS dosen,

matkul.nama_matkul,
matkul.kode_matkul

FROM pengajaran

JOIN dosen
ON pengajaran.dosen_id = dosen.id

JOIN matkul
ON pengajaran.matkul_id = matkul.id

WHERE pengajaran.hari = '$hari'

ORDER BY pengajaran.jam ASC

");

/*
|--------------------------------------------------------------------------
| Agenda Akademik Terdekat
|--------------------------------------------------------------------------
*/

$agenda = mysqli_query($conn, "

SELECT *

FROM kalender_akademik

WHERE tanggal_mulai >= CURDATE()

ORDER BY tanggal_mulai ASC

LIMIT 5

");

?>

<?php include '../layouts/header.php'; ?>

<?php include '../layouts/sidebar.php'; ?>

<div class="main">

```
<h1 class="mb-4">
    Dashboard WEB Kampus
</h1>

<div class="row">

    <div class="col-md-3 mb-4">

        <div class="card-stat glow-blue">

            <h3><?= $mahasiswa; ?></h3>

            <p>Mahasiswa</p>

        </div>

    </div>

    <div class="col-md-3 mb-4">

        <div class="card-stat glow-green">

            <h3><?= $dosen; ?></h3>

            <p>Dosen</p>

        </div>

    </div>

    <div class="col-md-3 mb-4">

        <div class="card-stat glow-orange">

            <h3><?= $matkul; ?></h3>

            <p>Mata Kuliah</p>

        </div>

    </div>

    <div class="col-md-3 mb-4">

        <div class="card-stat glow-red">

            <h3><?= $krs; ?></h3>

            <p>KRS</p>

        </div>

    </div>

    <div class="col-md-3 mb-4">

        <div class="card-stat glow-purple">

            <h3><?= $jadwal; ?></h3>

            <p>Jadwal Kuliah</p>

        </div>

    </div>

</div>

<!-- Jadwal Hari Ini -->

<div class="card-modern mt-4">

    <h3 class="mb-3">
        Jadwal Hari Ini (<?= $hari; ?>)
    </h3>

    <div class="table-responsive">

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>Kode MK</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>Jam</th>
                    <th>Ruangan</th>

                </tr>

            </thead>

            <tbody>

            <?php if(mysqli_num_rows($jadwalHariIni) > 0){ ?>

                <?php while($row = mysqli_fetch_assoc($jadwalHariIni)){ ?>

                <tr>

                    <td><?= $row['kode_matkul']; ?></td>

                    <td><?= $row['nama_matkul']; ?></td>

                    <td><?= $row['dosen']; ?></td>

                    <td><?= $row['jam']; ?></td>

                    <td><?= $row['ruangan']; ?></td>

                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>

                    <td colspan="5" class="text-center">

                        Tidak ada jadwal hari ini

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<div class="card-modern mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3>Agenda Akademik Terdekat</h3>

        <a href="../kalender_akademik/index.php"
        class="btn btn-primary">

            Lihat Semua

        </a>

    </div>

    <?php if(mysqli_num_rows($agenda) > 0){ ?>

        <?php while($row = mysqli_fetch_assoc($agenda)){ ?>

            <div class="border-bottom pb-3 mb-3">

                <h5>

                    <?= htmlspecialchars($row['kegiatan']); ?>

                </h5>

                <p class="mb-1">

                    <?= htmlspecialchars($row['deskripsi']); ?>

                </p>

                <small>

                    <?= date(
                    'd M Y',
                    strtotime(
                    $row['tanggal_mulai']
                    )); ?>

                    -

                    <?= date(
                    'd M Y',
                    strtotime(
                    $row['tanggal_selesai']
                    )); ?>

                </small>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="alert alert-info">

            Belum ada agenda akademik.

        </div>

    <?php } ?>

</div>

<!-- Grafik -->

<div class="card-modern mt-4">

    <h3 class="mb-4">

        Statistik Kampus

    </h3>

    <canvas id="myChart"></canvas>

</div>
```

</div>

<script>

const ctx =
document.getElementById('myChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [

            'Mahasiswa',
            'Dosen',
            'Matkul',
            'KRS',
            'Jadwal'

        ],

        datasets: [{

            label: 'Data Kampus',

            data: [

                <?= $mahasiswa; ?>,
                <?= $dosen; ?>,
                <?= $matkul; ?>,
                <?= $krs; ?>,
                <?= $jadwal; ?>

            ],

            borderWidth: 2

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                labels: {

                    color: 'white'

                }

            }

        },

        scales: {

            y: {

                beginAtZero: true,

                ticks: {

                    color: 'white'

                }

            },

            x: {

                ticks: {

                    color: 'white'

                }

            }

        }

    }

});


</script>

<?php include '../layouts/footer.php'; ?>
<script>
function toggleSidebar(){
    document.querySelector('.sidebar')
    .classList.toggle('active');
}
</script>
</body>
</html>
