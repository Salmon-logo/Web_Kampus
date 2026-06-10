<?php
include "config/Database.php";

$q = mysqli_query($conn,"SELECT * FROM mahasiswa");

while($row = mysqli_fetch_assoc($q)){

    $hash = password_hash(
        $row['nim'],
        PASSWORD_DEFAULT
    );

    mysqli_query($conn,"
        UPDATE mahasiswa
        SET password='$hash'
        WHERE id='{$row['id']}'
    ");
}

echo "Password mahasiswa berhasil dibuat.";