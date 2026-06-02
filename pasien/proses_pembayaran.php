<?php
include '../koneksi.php';

if(isset($_POST['bayar'])){

    $booking_id = $_POST['booking_id'];
    $nama_pasien = $_POST['nama_pasien'];
    $jenis_perawatan = $_POST['jenis_perawatan'];
    $metode = $_POST['metode_pembayaran'];
    $total = $_POST['total_bayar'];

    $bukti = $_FILES['bukti']['name'];
    $tmp   = $_FILES['bukti']['tmp_name'];

    move_uploaded_file($tmp,"../upload/".$bukti);

    mysqli_query($conn,"
    INSERT INTO pembayaran
    (
        booking_id,
        nama_pasien,
        jenis_perawatan,
        metode_pembayaran,
        total_bayar,
        bukti_pembayaran,
        status_pembayaran
    )
    VALUES
    (
        '$booking_id',
        '$nama_pasien',
        '$jenis_perawatan',
        '$metode',
        '$total',
        '$bukti',
        'pending'
    )
    ");

    mysqli_query($conn,"
    UPDATE booking
    SET status='menunggu_konfirmasi'
    WHERE id='$booking_id'
    ");

    echo "
    <script>
    alert('Pembayaran berhasil dikirim');
    window.location='riwayat.php';
    </script>
    ";
}
?>