<?php
include '../auth.php';
include '../koneksi.php';


$id = $_SESSION['id'];

$booking = mysqli_query($conn,
"SELECT COUNT(*) as total 
FROM booking 
WHERE user_id='$id' 
AND (status='Pending' OR status='Diproses')");

$bk = mysqli_fetch_assoc($booking);
$booking_aktif = $bk['total'];

// riwayat
$riwayat = mysqli_query($conn,
"SELECT COUNT(*) as total 
FROM booking 
WHERE user_id='$id' AND status='terkonfirmasi'");

$rw = mysqli_fetch_assoc($riwayat);
$total_riwayat = $rw['total'];

// dokter
$dokter = mysqli_query($conn,
"SELECT COUNT(*) as total FROM dokter");

$dr = mysqli_fetch_assoc($dokter);
$total_dokter = $dr['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Pasien</title>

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

.card:hover{
transform:translateY(-8px);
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

<body class="relative text-slate-800">

<div class="blur1"></div>
<div class="blur2"></div>

<div class="flex flex-col md:flex-row min-h-screen relative z-10">

<!-- SIDEBAR -->
<div class="w-full md:w-80 glass border-b md:border-b-0 md:border-r border-white/30 p-6 md:p-8">
<!-- LOGO -->
<div class="mb-14">

<h1 class="text-2xl md:text-4xl font-extrabold text-cyan-500 mb-2">
DentalCare
</h1>

<p class="text-slate-500">
Patient Dashboard
</p>

</div>

<!-- MENU -->
<ul class="space-y-5">

<li>
<a href="dashboard.php"
class="flex items-center gap-4 bg-cyan-100 text-cyan-500 p-5 rounded-3xl font-semibold">

<div class="text-2xl">🏠</div>

Dashboard
</a>
</li>
<!-- Layanan Klinik -->
<li>
<a href="layanan_klinik.php"
class="flex items-center gap-4 hover:bg-orange-100 p-5 rounded-3xl transition group">

<div class="text-2xl">📋</div>

<span class="font-semibold text-slate-700 group-hover:text-orange-500">
Layanan Klinik
</span>

</a>
</li>
<li>
<a href="booking.php"
class="flex items-center gap-4 hover:bg-emerald-100 p-5 rounded-3xl transition group">

<div class="text-2xl">📅</div>

<span class="font-semibold text-slate-700 group-hover:text-emerald-500">
Booking
</span>

</a>
</li>

<li>
<a href="riwayat.php"
class="flex items-center gap-4 hover:bg-pink-100 p-5 rounded-3xl transition group">

<div class="text-2xl">🕘</div>

<span class="font-semibold text-slate-700 group-hover:text-pink-500">
Riwayat
</span>

</a>
</li>




<!-- LOGOUT -->
<li class="pt-100">

<a href="../logout.php"
class="flex items-center gap-4 bg-red-100 hover:bg-red-200 p-5 rounded-3xl transition">

<div class="text-2xl">🚪</div>

<span class="font-semibold text-red-500">
Logout
</span>

</a>

</li>

</ul>

</div>

<!-- MAIN -->
<div class="flex-1 p-5 md:p-10">

<!-- HEADER -->
<div class="glass rounded-[40px] p-10 mb-10">

<h1 class="text-3xl md:text-5xl font-extrabold mb-4">

Halo,
<span class="text-cyan-500">
<?= $_SESSION['nama']; ?>
</span>
👋

</h1>

<p class="text-slate-600 text-lg">
Selamat datang di dashboard pasien DentalCare
</p>

</div>

<!-- STATS -->
<div class="grid md:grid-cols-3 gap-8">

<!-- BOOKING -->
<div class="glass card p-8 rounded-[35px] transition duration-300">

<div class="flex items-center justify-between mb-6">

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
Menunggu / Diproses
</p>

</div>

<!-- RIWAYAT -->
<div class="glass card p-8 rounded-[35px] transition duration-300">

<div class="flex items-center justify-between mb-6">

<h2 class="text-xl font-semibold text-slate-700">
Riwayat
</h2>

<div class="text-5xl">
🕘
</div>

</div>

<p class="text-6xl font-extrabold text-pink-500">
<?= $total_riwayat ?>
</p>

<p class="mt-4 text-slate-500">
Total kunjungan selesai
</p>

</div>

<!-- DOKTER -->
<div class="glass card p-8 rounded-[35px] transition duration-300">

<div class="flex items-center justify-between mb-6">

<h2 class="text-xl font-semibold text-slate-700">
Dokter
</h2>

<div class="text-5xl">
🦷
</div>

</div>

<p class="text-6xl font-extrabold text-emerald-500">
<?= $total_dokter ?>
</p>

<p class="mt-4 text-slate-500">
Dokter tersedia
</p>

</div>
<!-- WELCOME CARD -->
<div class="glass rounded-[40px] p-10 mt-12 md:col-span-3">

<div class="flex flex-col md:flex-row items-center justify-between gap-10">

<div>

<h2 class="text-4xl font-extrabold mb-5">
DentalCare User 
</h2>

<p class="text-slate-600 text-lg leading-relaxed max-w-3xl">
DentalCare hadir untuk memberikan kemudahan dalam pelayanan kesehatan gigi. Booking dokter, pantau status pemeriksaan, lihat riwayat kunjungan, dan lakukan pembayaran secara praktis dalam satu dashboard terpadu.
</p>

</div>

<img src="../assets/image/gigidashboard.jpg" class="w-64">

</div>

</div>
</div>

</div>

</div>

</body>
</html>