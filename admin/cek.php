<?php

include '../koneksi.php';

$hash = password_hash('123', PASSWORD_DEFAULT);

echo "Hash: ".$hash."<br><br>";

mysqli_query($conn,"
UPDATE users
SET password='$hash'
WHERE email='admin@gmail.com'
");

echo "Password admin berhasil direset";

?>