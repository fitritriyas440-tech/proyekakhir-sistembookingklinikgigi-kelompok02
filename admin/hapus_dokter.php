<?php
include '../koneksi.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    // ambil foto dokter
    $query = mysqli_query($conn,
    "SELECT * FROM dokter WHERE id='$id'");

    $data = mysqli_fetch_assoc($query);

    // hapus foto dari folder upload
    if($data && file_exists("../upload/".$data['foto'])){

        unlink("../upload/".$data['foto']);
    }

    // hapus data dokter
    mysqli_query($conn,
    "DELETE FROM dokter WHERE id='$id'");

    // redirect
    header("Location: dokter.php");
    exit;

}else{

    echo "ID dokter tidak ditemukan!";
}
?>