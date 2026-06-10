<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registrasi Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    overflow:hidden;
}

.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,.08);
    animation:float 6s infinite ease-in-out;
}

.circle:nth-child(1){
    width:300px;
    height:300px;
    top:-100px;
    left:-100px;
}

.circle:nth-child(2){
    width:220px;
    height:220px;
    bottom:-60px;
    right:-60px;
}

.register-box{
    width:500px;
    padding:40px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.1);
    backdrop-filter:blur(20px);
    border-radius:25px;
    color:white;
    position:relative;
    z-index:10;
}

.register-box h2{
    text-align:center;
    margin-bottom:25px;
    color:#00c6ff;
}

.form-control{
    background:rgba(255,255,255,.08);
    border:none;
    color:white;
    margin-bottom:15px;
    height:50px;
}

.form-control::placeholder{
    color:#ddd;
}

.form-control:focus{
    background:rgba(255,255,255,.15);
    color:white;
    box-shadow:0 0 15px #00c6ff;
}

.btn-register{
    width:100%;
    height:50px;
    border:none;
    border-radius:15px;
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    color:white;
    font-size:17px;
    transition:.3s;
}

.btn-register:hover{
    transform:translateY(-2px);
    box-shadow:0 0 20px #00c6ff;
}

.login-link{
    text-align:center;
    margin-top:20px;
}

.login-link a{
    color:#00c6ff;
    text-decoration:none;
    font-weight:bold;
}

@keyframes float{

    0%{
        transform:translateY(0);
    }

    50%{
        transform:translateY(30px);
    }

    100%{
        transform:translateY(0);
    }

}

</style>

</head>
<body>

<div class="circle"></div>
<div class="circle"></div>

<div class="register-box">

<h2>
<i class="fas fa-user-graduate"></i>
Registrasi Mahasiswa
</h2>

<form action="proses.php" method="POST">

<input
type="text"
name="username"
class="form-control"
placeholder="Username"
required>

<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required>

<input
type="password"
name="konfirmasi"
class="form-control"
placeholder="Konfirmasi Password"
required>

<button type="submit" class="btn-register">
DAFTAR SEKARANG
</button>

</form>

<div class="login-link">

Sudah punya akun?

<br>

<a href="../auth/login.php">
Login Disini
</a>

</div>

</div>

</body>
</html>