<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Laporan WEB KAMPUS</h1>

        <a href="../dashboard/index.php"
        class="btn btn-secondary">

            Kembali Dashboard

        </a>

    </div>

    <div class="row">

        <!-- MAHASISWA -->
        <div class="col-md-4 mb-4">

            <div class="card-stat glow-blue text-center p-4">

                <h3>Mahasiswa</h3>

                <a href="mahasiswa.php"
                class="btn btn-light mt-3">

                    Lihat Laporan

                </a>

            </div>

        </div>

        <!-- DOSEN -->
        <div class="col-md-4 mb-4">

            <div class="card-stat glow-green text-center p-4">

                <h3>Dosen</h3>

                <a href="dosen.php"
                class="btn btn-light mt-3">

                    Lihat Laporan

                </a>

            </div>

        </div>

        <!-- MATA KULIAH -->
        <div class="col-md-4 mb-4">

            <div class="card-stat glow-orange text-center p-4">

                <h3>Mata Kuliah</h3>

                <a href="matkul.php"
                class="btn btn-light mt-3">

                    Lihat Laporan

                </a>

            </div>

        </div>

        <!-- KRS -->
        <div class="col-md-4 mb-4">

            <div class="card-stat glow-red text-center p-4">

                <h3>KRS</h3>

                <a href="krs.php"
                class="btn btn-light mt-3">

                    Lihat Laporan

                </a>

            </div>

        </div>
<div class="col-md-4 mb-4">

    <div class="card-stat glow-purple">

        <h3>KHS</h3>

        <a href="khs.php"
        class="btn btn-light mt-3">

            Lihat Laporan

        </a>

    </div>

</div>

        <!-- PEMBAYARAN -->
        <div class="col-md-4 mb-4">

            <div class="card-stat glow-blue text-center p-4">

                <h3>Pembayaran</h3>

                <a href="pembayaran.php"
                class="btn btn-light mt-3">

                    Lihat Laporan

                </a>

            </div>

        </div>

        <!-- PENGAJARAN -->
        <div class="col-md-4 mb-4">

            <div class="card-stat glow-green text-center p-4">

                <h3>Pengajaran</h3>

                <a href="pengajaran.php"
                class="btn btn-light mt-3">

                    Lihat Laporan

                </a>

            </div>

        </div>

    </div>

</div>

<?php include '../layouts/footer.php'; ?>

</body>
</html>