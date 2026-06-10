<?php

include '../config/Database.php';

$data = mysqli_query($conn, "

SELECT

krs.nilai,

mahasiswa.nim,
mahasiswa.nama,
mahasiswa.jurusan,

matkul.kode_matkul,
matkul.nama_matkul,
matkul.sks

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

    <h1>Laporan KHS</h1>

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

    switch($row['nilai']){

        case 'A':
            $bobot = 4;
        break;

        case 'B+':
            $bobot = 3.5;
        break;

        case 'B':
            $bobot = 3;
        break;

        case 'C+':
            $bobot = 2.5;
        break;

        case 'C':
            $bobot = 2;
        break;

        case 'D':
            $bobot = 1;
        break;

        default:
            $bobot = 0;

    }

    $mutu = $row['sks'] * $bobot;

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

<td><?= $row['nilai']; ?></td>

<td><?= $bobot; ?></td>

<td><?= $mutu; ?></td>

</tr>

<?php } ?>

</tbody>

<tfoot>

<tr class="table-info">

<td colspan="6">

<b>Total</b>

</td>

<td>

<b><?= $total_sks; ?></b>

</td>

<td colspan="2"></td>

<td>

<b><?= $total_mutu; ?></b>

</td>

</tr>

<tr class="table-warning">

<td colspan="9">

<b>IPK</b>

</td>

<td>

<b>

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

</b>

</td>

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