<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login WEB KAMPUS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e293b);
}

.login-box{
    width:420px;
    padding:40px;
    background:rgba(255,255,255,.08);
    border-radius:20px;
    color:white;
}

.login-box h2{
    text-align:center;
    margin-bottom:25px;
    color:#00c6ff;
}

.form-control{
    margin-bottom:15px;
    height:50px;
}

.btn-login{
    width:100%;
    height:50px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
}

.info{
    margin-top:20px;
    font-size:14px;
    color:#cbd5e1;
}

</style>

</head>
<body>

<div class="login-box">

<h2>
<i class="fas fa-graduation-cap"></i>
WEB KAMPUS
</h2>

<form action="login_proses.php" method="POST">

<input
type="text"
name="username"
class="form-control"
placeholder="Username / NIDN / NIM"
required>

<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required>

<button type="submit" class="btn-login">
LOGIN
</button>

</form>

<div class="info">

<b>Admin</b><br>
Username : admin<br>

<hr>

<b>Dosen</b><br>
Username : NIDN<br>
Password Awal : NIDN

<hr>

<b>Mahasiswa</b><br>
Username : NIM<br>
Password Awal : NIM

</div>

</div>

</body>
</html>