<?php
// hash.php
// Generate password hash otomatis

$password = "NONA18"; // ganti dengan password yang diinginkan

$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password Asli : " . $password . "<br>";
echo "Hash Password : " . $hash;
?>