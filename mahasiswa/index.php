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

/* =========================
   SEARCH
========================= */
if(isset($_GET['search'])){

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $data = mysqli_query($conn, "

        SELECT * FROM mahasiswa
        WHERE
            nama LIKE '%$search%'
            OR nim LIKE '%$search%'
            OR jurusan LIKE '%$search%'
        ORDER BY nama ASC

    ");

}else{

    $data = mysqli_query($conn, "

        SELECT * FROM mahasiswa
        ORDER BY nama ASC

    ");

}
?>

<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>Data Mahasiswa</h1>

    <div class="d-flex gap-2">

        <a href="../dashboard/index.php" class="btn btn-secondary">
            Kembali Dashboard
        </a>

        <a href="tambah.php" class="btn btn-primary">
            + Tambah Mahasiswa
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
        placeholder="Cari NIM, Nama, Jurusan..."
        value="<?= htmlspecialchars($search); ?>">

        <button type="submit" class="btn btn-primary">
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
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    <?php $no = 1; ?>
    <?php while($row = mysqli_fetch_assoc($data)) { ?>

        <tr>

            <td><?= $no++; ?></td>

            <td><?= htmlspecialchars($row['nim']); ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['jurusan']); ?></td>

            <td>

                <?php if(!empty($row['foto'])) { ?>

                    <img
                    src="../assets/uploads/<?= $row['foto']; ?>"
                    width="80"
                    height="80"
                    style="object-fit:cover;border-radius:10px;border:2px solid #444;">

                <?php } else { ?>

                    <div style="
                    width:80px;
                    height:80px;
                    background:#333;
                    color:#fff;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    border-radius:10px;
                    font-size:12px;
                    ">
                        No Image
                    </div>

                <?php } ?>

            </td>

            <td>

                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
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

<!-- SWEETALERT + JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function hapusData(id){

    Swal.fire({
        title: 'Yakin hapus data?',
        text: "Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!'
    }).then((result) => {

        if (result.isConfirmed) {
            window.location.href = "hapus.php?id=" + id;
        }

    });

}

</script>

<?php include '../layouts/footer.php'; ?>