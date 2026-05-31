<?php

include '../config/Database.php';

$id = $_GET['id'];

$query = mysqli_query($conn,

"DELETE FROM dosen
WHERE id='$id'"

);

if($query){

    header("Location: index.php");

}else{

    echo "Gagal hapus";

}

?>