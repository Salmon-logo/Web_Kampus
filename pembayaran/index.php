<?php

session_start();

if(
    !isset($_SESSION['admin'])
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

    pembayaran.*,
    mahasiswa.nama

    FROM pembayaran

    JOIN mahasiswa
    ON pembayaran.mahasiswa_id = mahasiswa.id

    WHERE mahasiswa.nama
    LIKE '%$search%'

    ORDER BY pembayaran.id DESC

    ");

}else{

    $data = mysqli_query($conn, "

    SELECT

    pembayaran.*,
    mahasiswa.nama

    FROM pembayaran

    JOIN mahasiswa
    ON pembayaran.mahasiswa_id = mahasiswa.id

    ORDER BY pembayaran.id DESC

    ");

}

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Pembayaran Mahasiswa</h1>

        <div class="d-flex gap-2">

            <a href="../dashboard/index.php"
            class="btn btn-secondary">

                Kembali Dashboard

            </a>

            <a href="bayar.php"
            class="btn btn-primary">

                + Tambah Pembayaran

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
            placeholder="Cari Mahasiswa..."
            value="<?= $search; ?>">

            <button
            type="submit"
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
                    <th>Mahasiswa</th>
                    <th>Tanggal</th>
                    <th>Nominal</th>
                    <th>Status</th>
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

                    <td><?= $row['nama']; ?></td>

                    <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>

                    <td>

                        <strong>

                        Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>

                        </strong>

                    </td>

                    <td>

                        <?php if($row['status'] == "Lunas"){ ?>

                            <span class="badge bg-success">

                                Lunas

                            </span>

                        <?php } else { ?>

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

                        <button
                        onclick="hapusData(<?= $row['id']; ?>)"
                        class="btn btn-danger btn-sm">

                            Hapus

                        </button>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<script>

function hapusData(id){

    Swal.fire({

        title: 'Hapus Pembayaran?',
        text: 'Data yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus'

    }).then((result)=>{

        if(result.isConfirmed){

            window.location =
            'hapus.php?id=' + id;

        }

    });

}

</script>

<?php include '../layouts/footer.php'; ?>

</body>
</html>