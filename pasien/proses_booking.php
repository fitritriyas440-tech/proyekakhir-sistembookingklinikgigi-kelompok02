<?php
include '../auth.php';
include '../koneksi.php';

$user_id   = $_SESSION['id'];
$dokter_id = $_POST['dokter_id'];
$layanan   = $_POST['layanan'];
$tanggal   = $_POST['tanggal'];
$keluhan   = $_POST['keluhan'];

/*
========================
CEK HARI
========================
*/

$hari = date('N', strtotime($tanggal));

if($hari >= 6){

    echo "
    <script>
    alert('Booking hanya bisa hari Senin - Jumat!');
    window.location='booking.php';
    </script>
    ";

    exit;
}

/*
========================
AMBIL DATA DOKTER
========================
*/

$ambilDokter = mysqli_query($conn,
"SELECT * FROM dokter WHERE id='$dokter_id'");

$dataDokter = mysqli_fetch_assoc($ambilDokter);

$kuota = $dataDokter['kuota'];
$jam_booking  = $dataDokter['jam_shift'];


$cekBooking = mysqli_query($conn,"
SELECT COUNT(*) as total
FROM booking
WHERE dokter_id='$dokter_id'
AND tanggal_booking='$tanggal'
");

$dataBooking = mysqli_fetch_assoc($cekBooking);
$totalBooking = $dataBooking['total'];

if($totalBooking >= $kuota){

    echo "
    <script>
    alert('Kuota dokter sudah penuh di tanggal tersebut!');
    window.location='booking.php';
    </script>
    ";

    exit;
}


$query = mysqli_query($conn,
"INSERT INTO booking
(user_id,dokter_id,layanan,tanggal_booking,jam_booking,keluhan,status)
VALUES
('$user_id','$dokter_id','$layanan','$tanggal','$jam_booking','$keluhan','Pending')
");

$booking_id = mysqli_insert_id($conn);



if($query){

    echo "
    <script>
    alert('Booking berhasil dibuat!');
    window.location='pembayaran.php';
    </script>
    ";

}else{

    echo "
    <script>
    alert('Booking gagal!');
    window.location='booking.php';
    </script>
    ";

}
?>