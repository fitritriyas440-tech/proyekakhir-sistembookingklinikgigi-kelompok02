<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE pembayaran
SET status_pembayaran='lunas'
WHERE id='$id'");

header("Location: pembayaran.php");
?>