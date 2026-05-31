<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login WEB KAMPUS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    overflow:hidden;
}

/* FLOATING CIRCLE */

.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.1);
    animation:float 6s infinite ease-in-out;
}

.circle:nth-child(1){
    width:300px;
    height:300px;
    top:-100px;
    left:-100px;
}

.circle:nth-child(2){
    width:200px;
    height:200px;
    bottom:-50px;
    right:-50px;
}

/* LOGIN */

.login-box{
    width:400px;
    padding:40px;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(20px);
    border-radius:25px;
    color:white;
    position:relative;
    z-index:2;
    animation:fadeIn 1s ease;
}

.login-box h2{
    text-align:center;
    margin-bottom:30px;
    color:#00c6ff;
    text-shadow:0 0 20px #00c6ff;
}

.form-control{
    background:rgba(255,255,255,0.1);
    border:none;
    color:white;
    margin-bottom:20px;
    height:50px;
}

.form-control:focus{
    background:rgba(255,255,255,0.15);
    color:white;
    box-shadow:0 0 15px #00c6ff;
}

.btn-login{
    width:100%;
    height:50px;
    border:none;
    border-radius:15px;
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    color:white;
    font-size:18px;
    transition:0.4s;
}

.btn-login:hover{
    transform:scale(1.05);
    box-shadow:0 0 25px #00c6ff;
}

/* ANIMATION */

@keyframes float{
    0%{
        transform:translateY(0px);
    }
    50%{
        transform:translateY(30px);
    }
    100%{
        transform:translateY(0px);
    }
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:scale(0.8);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

</style>

</head>
<body>

<div class="circle"></div>
<div class="circle"></div>

<div class="login-box">

    <h2>WEB KAMPUS</h2>

    <form action="login_proses.php" method="POST">

        <input type="text"
        name="username"
        class="form-control"
        placeholder="Username">

        <input type="password"
        name="password"
        class="form-control"
        placeholder="Password">

        <button class="btn-login">
            LOGIN
        </button>

    </form>

</div>

</body>
</html>