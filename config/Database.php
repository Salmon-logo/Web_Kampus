<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "web_kampus"
);

if(!$conn){
    die("Koneksi gagal");
}