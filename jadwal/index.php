<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/Database.php';

$search = "";

if(isset($_GET['search']) && !empty($_GET['search'])){

    $search = mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );

    $data = mysqli_query($conn, "

    SELECT

    pengajaran.*,

    dosen.nama AS dosen,

    matkul.kode_matkul,
    matkul.nama_matkul,
    matkul.sks

    FROM pengajaran

    JOIN dosen
    ON pengajaran.dosen_id = dosen.id

    JOIN matkul
    ON pengajaran.matkul_id = matkul.id

    WHERE

    dosen.nama LIKE '%$search%'

    OR matkul.nama_matkul LIKE '%$search%'

    OR pengajaran.hari LIKE '%$search%'

    OR pengajaran.ruangan LIKE '%$search%'

    ORDER BY pengajaran.hari ASC

    ");

}else{

    $data = mysqli_query($conn, "

    SELECT

    pengajaran.*,

    dosen.nama AS dosen,

    matkul.kode_matkul,
    matkul.nama_matkul,
    matkul.sks

    FROM pengajaran

    JOIN dosen
    ON pengajaran.dosen_id = dosen.id

    JOIN matkul
    ON pengajaran.matkul_id = matkul.id

    ORDER BY pengajaran.hari ASC

    ");

}

?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<button class="menu-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>
<div class="main">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Jadwal Kuliah</h1>

        <a href="../dashboard/index.php"
        class="btn btn-secondary">

            Kembali Dashboard

        </a>

    </div>

    <form method="GET" class="mb-4">

        <div class="input-group">

            <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari Mata Kuliah, Dosen, Hari atau Ruangan..."
            value="<?= htmlspecialchars($search); ?>">

            <button
            class="btn btn-primary">

                Search

            </button>

        </div>

    </form>

    <div class="card-modern">

        <table class="table table-dark table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Kode MK</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Ruangan</th>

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

                    <td><?= $row['kode_matkul']; ?></td>

                    <td><?= $row['nama_matkul']; ?></td>

                    <td><?= $row['sks']; ?> SKS</td>

                    <td><?= $row['dosen']; ?></td>

                    <td><?= $row['hari']; ?></td>

                    <td><?= $row['jam']; ?></td>

                    <td><?= $row['ruangan']; ?></td>

                </tr>

            <?php

                }

            }else{

            ?>

                <tr>

                    <td colspan="8" class="text-center">

                        Data Jadwal Belum Tersedia

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include '../layouts/footer.php'; ?>

</body>
</html>