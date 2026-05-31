<?php

session_start();

include '../config/Database.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,

"SELECT * FROM admin
WHERE username='$username'
");

$data = mysqli_fetch_assoc($query);

if($data){

    // CEK PASSWORD BCRYPT

    if(password_verify($password, $data['password'])){

        // SESSION ARRAY
        $_SESSION['admin'] = $data;

        // ROLE LOGIN

        if($data['role'] == "admin"){

            header("Location: ../dashboard/");

        }

        elseif($data['role'] == "dosen"){

            header("Location: ../dashboard/dosen.php");

        }

        elseif($data['role'] == "mahasiswa"){

            header("Location: ../dashboard/mahasiswa.php");

        }

    }else{

        echo "

        <script>

        alert('Password salah');
        window.location='login.php';

        </script>

        ";

    }

}else{

    echo "

    <script>

    alert('Username tidak ditemukan');
    window.location='login.php';

    </script>

    ";

}