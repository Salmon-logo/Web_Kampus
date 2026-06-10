<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';
include '../classes/Khs.php';

$khs = new Khs($conn);

if(isset($_GET['search']) && !empty($_GET['search'])){

    $search = $_GET['search'];

    $data = $khs->cari($search);

}else{

    $search = "";

    $data = $khs->tampil();

}

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Kartu Hasil Studi (KHS)</h1>

        <div>

            <a href="../dashboard/index.php"
            class="btn btn-secondary">

                Kembali Dashboard

            </a>

            <button
            onclick="window.print()"
            class="btn btn-success">

                Print

            </button>

        </div>

    </div>

    <!-- SEARCH -->

    <form method="GET" class="mb-4">

        <div class="input-group">

            <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari NIM / Nama Mahasiswa..."
            value="<?= $search; ?>">

            <button
            class="btn btn-primary">

                Search

            </button>

        </div>

    </form>

    <div class="card-modern p-3">

        <table class="table table-dark table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>NIM</th>
                    <th>Mahasiswa</th>
                    <th>Jurusan</th>
                    <th>Kode MK</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Nilai</th>
                    <th>Bobot</th>
                    <th>Mutu</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $no = 1;

            $total_sks = 0;
            $total_mutu = 0;

            while($row = mysqli_fetch_assoc($data)){

                $mutu = $row['sks'] * $row['bobot'];

                $total_sks += $row['sks'];
                $total_mutu += $mutu;

            ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $row['nim']; ?></td>

                    <td><?= $row['nama']; ?></td>

                    <td><?= $row['jurusan']; ?></td>

                    <td><?= $row['kode_matkul']; ?></td>

                    <td><?= $row['nama_matkul']; ?></td>

                    <td><?= $row['sks']; ?></td>

                    <td>

                        <span class="badge bg-success">

                            <?= $row['nilai']; ?>

                        </span>

                    </td>

                    <td><?= $row['bobot']; ?></td>

                    <td><?= $mutu; ?></td>

                </tr>

            <?php } ?>

            </tbody>

            <tfoot>

                <tr class="table-info">

                    <th colspan="6">

                        Total

                    </th>

                    <th>

                        <?= $total_sks; ?>

                    </th>

                    <th colspan="2"></th>

                    <th>

                        <?= $total_mutu; ?>

                    </th>

                </tr>

                <tr class="table-warning">

                    <th colspan="9">

                        IPK

                    </th>

                    <th>

                        <?php

                        if($total_sks > 0){

                            echo round(
                                $total_mutu /
                                $total_sks,
                                2
                            );

                        }else{

                            echo "0.00";

                        }

                        ?>

                    </th>

                </tr>

            </tfoot>

        </table>

    </div>

</div>

<style>

@media print{

    .sidebar,
    .btn,
    footer{

        display:none;

    }

    .main{

        width:100%;
        margin:0;

    }

}

</style>

<?php include '../layouts/footer.php'; ?>