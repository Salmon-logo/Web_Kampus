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

        SELECT *
        FROM matkul

        WHERE

        kode_matkul LIKE '%$search%'

        OR nama_matkul LIKE '%$search%'

        ORDER BY nama_matkul ASC

    ");

}else{

    $data = mysqli_query($conn, "

        SELECT *
        FROM matkul

        ORDER BY nama_matkul ASC

    ");

}

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>
            Data Mata Kuliah
        </h1>

        <div class="d-flex gap-2">

            <a href="../dashboard/index.php"
            class="btn btn-secondary">

                Kembali Dashboard

            </a>

            <a href="tambah.php"
            class="btn btn-primary">

                + Tambah Matkul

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
            placeholder="Cari kode atau nama mata kuliah..."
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
                    <th>Kode Matkul</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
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

                    <td><?= $row['kode_matkul']; ?></td>

                    <td><?= $row['nama_matkul']; ?></td>

                    <td><?= $row['sks']; ?> SKS</td>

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

        title: 'Hapus Data?',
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