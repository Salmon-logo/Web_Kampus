<?php

session_start();

if(
    !isset($_SESSION['admin']) ||
    (
        $_SESSION['admin']['role'] != "admin"
        &&
        $_SESSION['admin']['role'] != "dosen"
    )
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

    pengajaran.*,

    dosen.nama AS dosen,

    matkul.nama_matkul AS matkul

    FROM pengajaran

    JOIN dosen
    ON pengajaran.dosen_id = dosen.id

    JOIN matkul
    ON pengajaran.matkul_id = matkul.id

    WHERE

    dosen.nama LIKE '%$search%'

    OR matkul.nama_matkul LIKE '%$search%'

    ORDER BY pengajaran.hari ASC,
             pengajaran.jam ASC

    ");

}else{

    $data = mysqli_query($conn, "

    SELECT

    pengajaran.*,

    dosen.nama AS dosen,

    matkul.nama_matkul AS matkul

    FROM pengajaran

    JOIN dosen
    ON pengajaran.dosen_id = dosen.id

    JOIN matkul
    ON pengajaran.matkul_id = matkul.id

    ORDER BY pengajaran.hari ASC,
             pengajaran.jam ASC

    ");

}

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Data Pengajaran</h1>

        <div class="d-flex gap-2">

            <a href="../dashboard/index.php"
            class="btn btn-secondary">

                Kembali Dashboard

            </a>

            <a href="tambah.php"
            class="btn btn-primary">

                + Tambah Pengajaran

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
            placeholder="Cari Dosen atau Mata Kuliah..."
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
                    <th>Dosen</th>
                    <th>Mata Kuliah</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Ruangan</th>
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

                    <td><?= $row['dosen']; ?></td>

                    <td><?= $row['matkul']; ?></td>

                    <td><?= $row['hari']; ?></td>

                    <td><?= $row['jam']; ?></td>

                    <td><?= $row['ruangan']; ?></td>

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

        title: 'Hapus Data Pengajaran?',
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