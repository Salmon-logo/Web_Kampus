<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

$search = "";

if(isset($_GET['search'])){

    $search = mysqli_real_escape_string(
        $conn,
        trim($_GET['search'])
    );

    $query = "
    SELECT
        pembayaran.*,
        mahasiswa.nama
    FROM pembayaran
    JOIN mahasiswa
        ON pembayaran.mahasiswa_id = mahasiswa.id
    WHERE mahasiswa.nama LIKE '%$search%'
    ORDER BY pembayaran.id DESC
    ";

}else{

    $query = "
    SELECT
        pembayaran.*,
        mahasiswa.nama
    FROM pembayaran
    JOIN mahasiswa
        ON pembayaran.mahasiswa_id = mahasiswa.id
    ORDER BY pembayaran.id DESC
    ";
}

$data = mysqli_query($conn,$query);

$totalPembayaran = mysqli_num_rows($data);

mysqli_data_seek($data,0);

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="main">

    <div class="container-fluid">

        <div class="row mb-4">

            <div class="col-md-8">

                <h2 class="fw-bold">
                    Pembayaran Mahasiswa
                </h2>

                <p class="text-muted">
                    Kelola seluruh pembayaran mahasiswa
                </p>

            </div>

            <div class="col-md-4 text-end">

                <a href="../dashboard/index.php"
                class="btn btn-secondary">

                    Dashboard

                </a>

                <a href="bayar.php"
                class="btn btn-primary">

                    + Tambah Pembayaran

                </a>

            </div>

        </div>

        <div class="row mb-4">

            <div class="col-md-3">

                <div class="card shadow border-0">

                    <div class="card-body">

                        <h6 class="text-muted">
                            Total Pembayaran
                        </h6>

                        <h2 class="fw-bold text-primary">
                            <?= $totalPembayaran ?>
                        </h2>

                    </div>

                </div>

            </div>

        </div>

        <div class="card shadow border-0">

            <div class="card-header bg-white">

                <form method="GET">

                    <div class="input-group">

                        <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari mahasiswa..."
                        value="<?= htmlspecialchars($search); ?>">

                        <button
                        type="submit"
                        class="btn btn-primary">

                            Search

                        </button>

                    </div>

                </form>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Tanggal</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th width="180">Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        $no = 1;

                        if(mysqli_num_rows($data) > 0){

                            while($row = mysqli_fetch_assoc($data)){

                        ?>

                            <tr>

                                <td><?= $no++; ?></td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($row['nama']); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= date('d-m-Y',strtotime($row['tanggal'])); ?>
                                </td>

                                <td>

                                    <span class="fw-bold text-success">

                                        Rp <?= number_format($row['nominal'],0,',','.'); ?>

                                    </span>

                                </td>

                                <td>

                                <?php if($row['status']=="Lunas"){ ?>

                                    <span class="badge bg-success">

                                        Lunas

                                    </span>

                                <?php }else{ ?>

                                    <span class="badge bg-danger">

                                        Belum Lunas

                                    </span>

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
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">

                                        Hapus

                                    </a>

                                </td>

                            </tr>

                        <?php

                            }

                        }else{

                        ?>

                            <tr>

                                <td colspan="6"
                                class="text-center text-muted">

                                    Data pembayaran belum tersedia

                                </td>

                            </tr>

                        <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include '../layouts/footer.php'; ?>