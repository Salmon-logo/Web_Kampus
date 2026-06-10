<?php
include "config/Database.php";

$q = mysqli_query($conn,"SELECT * FROM dosen");

while($row = mysqli_fetch_assoc($q)){

    $hash = password_hash(
        $row['nidn'],
        PASSWORD_DEFAULT
    );

    mysqli_query($conn,"
        UPDATE dosen
        SET password='$hash'
        WHERE id='{$row['id']}'
    ");
}

echo "Password dosen berhasil dibuat.";