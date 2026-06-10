<?php
session_start();
include __DIR__ . "/../config/Database.php";

/* =========================
   CEK LOGIN
========================= */
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['admin']['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

$id_dosen = $_SESSION['admin']['id'];

$pesan = "";

/* =========================
   PROSES GANTI PASSWORD
========================= */
if (isset($_POST['submit'])) {

    $password_lama   = mysqli_real_escape_string($conn, $_POST['password_lama']);
    $password_baru   = mysqli_real_escape_string($conn, $_POST['password_baru']);
    $konfirmasi      = mysqli_real_escape_string($conn, $_POST['konfirmasi']);

    // ambil data dosen
    $query = mysqli_query($conn, "SELECT * FROM dosen WHERE id='$id_dosen'");
    $dosen = mysqli_fetch_assoc($query);

    if (!$dosen) {
        die("Data dosen tidak ditemukan");
    }

    // cek password lama
    if (!password_verify($password_lama, $dosen['password'])) {
        $pesan = "❌ Password lama salah!";
    }
    // cek konfirmasi
    else if ($password_baru != $konfirmasi) {
        $pesan = "❌ Konfirmasi password tidak cocok!";
    }
    // validasi panjang password
    else if (strlen($password_baru) < 6) {
        $pesan = "❌ Password minimal 6 karakter!";
    }
    else {
        // hash password baru
        $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);

        $update = mysqli_query($conn, "
            UPDATE dosen 
            SET password='$password_hash' 
            WHERE id='$id_dosen'
        ");

        if ($update) {
            $pesan = "✅ Password berhasil diubah!";
        } else {
            $pesan = "❌ Gagal mengubah password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ganti Password Dosen</title>

<style>
body{
margin:0;
font-family:Poppins,sans-serif;
background:#0f172a;
color:white;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.box{
background:#1e293b;
padding:30px;
border-radius:15px;
width:350px;
box-shadow:0 0 20px rgba(0,0,0,0.4);
}

h2{
text-align:center;
margin-bottom:20px;
}

input{
width:100%;
padding:12px;
margin-bottom:12px;
border:none;
border-radius:10px;
outline:none;
}

button{
width:100%;
padding:12px;
border:none;
border-radius:10px;
background:#2563eb;
color:white;
cursor:pointer;
transition:.3s;
}

button:hover{
background:#1d4ed8;
}

.msg{
text-align:center;
margin-bottom:10px;
font-size:14px;
color:#fbbf24;
}
</style>

</head>
<body>

<div class="box">

<h2>Ganti Password</h2>

<?php if ($pesan != "") { ?>
    <div class="msg"><?= $pesan; ?></div>
<?php } ?>

<form method="POST">

<input type="password" name="password_lama" placeholder="Password Lama" required>

<input type="password" name="password_baru" placeholder="Password Baru" required>

<input type="password" name="konfirmasi" placeholder="Konfirmasi Password" required>

<button type="submit" name="submit">Simpan</button>

</form>

</div>

</body>
</html>