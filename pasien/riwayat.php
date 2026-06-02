<?php
include '../auth.php';
include '../koneksi.php';

$id = $_SESSION['id'];

// booking aktif
$booking = mysqli_query($conn,"
SELECT COUNT(*) as total
FROM booking
WHERE user_id='$id'
AND (status='pending' OR status='menunggu_konfirmasi')
");

$bk = mysqli_fetch_assoc($booking);
$booking_aktif = $bk['total'];

// riwayat selesai
$riwayat = mysqli_query($conn,"
SELECT COUNT(*) as total
FROM booking
WHERE user_id='$id'
AND status='terkonfirmasi'
");

$rw = mysqli_fetch_assoc($riwayat);
$total_riwayat = $rw['total'];

// data riwayat
$search = isset($_GET['search']) ? $_GET['search'] : '';

$data = mysqli_query($conn,"
SELECT booking.*, dokter.nama_dokter
FROM booking
JOIN dokter ON booking.dokter_id=dokter.id
WHERE booking.user_id='$id'
AND dokter.nama_dokter LIKE '%$search%'
ORDER BY booking.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Riwayat Booking</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

body{
font-family:'Poppins',sans-serif;
background: linear-gradient(to bottom right,#dff9fb,#f5f7ff,#e0f7fa);
overflow-x:hidden;
}

.glass{
background: rgba(255,255,255,0.55);
backdrop-filter: blur(15px);
border:1px solid rgba(255,255,255,0.3);
box-shadow:0 10px 40px rgba(0,0,0,0.08);
}

.blur1{
position:absolute;
width:350px;
height:350px;
background:#67e8f9;
filter:blur(120px);
opacity:0.3;
border-radius:9999px;
top:-100px;
left:-100px;
}

.blur2{
position:absolute;
width:300px;
height:300px;
background:#c4b5fd;
filter:blur(120px);
opacity:0.3;
border-radius:9999px;
bottom:-100px;
right:-100px;
}

</style>

</head>

<body class="min-h-screen p-10 relative text-slate-800">

<div class="blur1"></div>
<div class="blur2"></div>

<div class="max-w-7xl mx-auto relative z-10">

<!-- HEADER -->
<div class="flex flex-col md:flex-row justify-between md:items-center gap-5 mb-12">

<div>

<h1 class="text-5xl font-extrabold text-cyan-500 mb-3">
Riwayat Booking
</h1>

<p class="text-slate-600 text-lg">
Lihat seluruh riwayat booking dokter gigi ✨
</p>

</div>

<a href="dashboard.php"
class="glass px-8 py-4 rounded-2xl font-semibold hover:scale-105 transition">
← Kembali
</a>

</div>

<!-- STATS -->
<div class="grid md:grid-cols-2 gap-8 mb-10">

<!-- BOOKING AKTIF -->
<div class="glass p-8 rounded-[35px]">

<div class="flex items-center justify-between mb-5">

<h2 class="text-xl font-semibold text-slate-700">
Booking Aktif
</h2>

<div class="text-5xl">
📅
</div>

</div>

<p class="text-6xl font-extrabold text-cyan-500">
<?= $booking_aktif ?>
</p>

<p class="mt-4 text-slate-500">
Pending / Menunggu Konfirmasi
</p>

</div>

<!-- RIWAYAT -->
<div class="glass p-8 rounded-[35px]">

<div class="flex items-center justify-between mb-5">

<h2 class="text-xl font-semibold text-slate-700">
Riwayat Selesai
</h2>

<div class="text-5xl">
🕘
</div>

</div>

<p class="text-6xl font-extrabold text-pink-500">
<?= $total_riwayat ?>
</p>

<p class="mt-4 text-slate-500">
Pembayaran yang telah dikonfirmasi
</p>

</div>

</div>
<form method="GET" class="mb-6">

<input
type="text"
name="search"
placeholder="Cari nama dokter..."
value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>"
class="p-3 rounded-xl border w-80">

<button
type="submit"
class="bg-cyan-500 text-white px-5 py-3 rounded-xl">

Cari

</button>

</form>




<!-- TABLE -->
<div class="glass rounded-[40px] overflow-hidden">

<table class="w-full">

<thead class="bg-white/40 text-slate-700">

<tr>

<th class="p-6 text-left font-bold">
Dokter
</th>

<th class="font-bold">
Tanggal
</th>

<th class="font-bold">
Jam
</th>

<th class="font-bold">
Status
</th>

</tr>

</thead>

<tbody>

<?php while($d = mysqli_fetch_assoc($data)) : ?>

<tr class="border-b border-white/30 hover:bg-white/20 transition">

<td class="p-6 font-semibold text-slate-700">
<?= $d['nama_dokter']; ?>
</td>

<td class="text-slate-600">
<?= $d['tanggal_booking']; ?>
</td>

<td class="text-slate-600">
<?= $d['jam_booking']; ?>
</td>

<td>

<?php
$status = strtolower($d['status']);
?>

<?php if($status == 'pending') : ?>

<span class="bg-yellow-500 text-white px-5 py-2 rounded-full">
Pending
</span>

<?php elseif($status == 'menunggu_konfirmasi') : ?>

<span class="bg-cyan-500 text-white px-5 py-2 rounded-full">
Menunggu Konfirmasi
</span>

<?php elseif($status == 'terkonfirmasi') : ?>

<span class="bg-emerald-500 text-white px-5 py-2 rounded-full">
Terkonfirmasi
</span>

<?php elseif($status == 'selesai') : ?>

<span class="bg-cyan-500 text-white px-5 py-2 rounded-full">
Selesai
</span>
<?php else : ?>

<span class="bg-red-500 text-white px-5 py-2 rounded-full">
<?= $d['status']; ?>
</span>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>