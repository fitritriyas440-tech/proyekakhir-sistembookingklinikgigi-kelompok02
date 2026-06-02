<?php
include '../auth.php';
include '../koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../pasien/dashboard.php");
    exit;
}

$totalBooking = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM booking"))['total'];

$totalDokter = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM dokter"))['total'];

$totalPasien = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM users WHERE ROLE='pasien'"))['total'];

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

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
transform: translateY(-8px);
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

<body class="text-slate-800 relative">

<div class="blur1"></div>
<div class="blur2"></div>

<div class="flex flex-col md:flex-row min-h-screen">

<!-- SIDEBAR -->
<?php include 'sidebar.php'; ?>

<!-- CONTENT -->
<div class="flex-1 p-5 md:p-10 relative z-10">

<!-- HEADER -->
<div class="mb-12">

<h1 class="text-3xl md:text-5xl font-extrabold mb-3">
Dashboard Admin
</h1>

<p class="text-slate-600 text-base md:text-lg">
Selamat datang di sistem DentalCare ✨
</p>

</div>

<!-- CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">

<!-- BOOKING -->
<div class="glass card p-6 md:p-8 rounded-[35px] transition duration-300">

<div class="flex items-center justify-between mb-6">

<h2 class="text-xl font-semibold text-slate-700">
Total Booking
</h2>

<div class="text-5xl">
📅
</div>

</div>

<p class="text-6xl font-extrabold text-cyan-500">
<?= $totalBooking; ?>
</p>

<p class="mt-4 text-slate-500">
Jumlah seluruh booking pasien
</p>

</div>

<!-- DOKTER -->
<div class="glass card p-6 md:p-8 rounded-[35px] transition duration-300">

<div class="flex items-center justify-between mb-6">

<h2 class="text-xl font-semibold text-slate-700">
Total Dokter
</h2>

<div class="text-5xl">
🦷
</div>

</div>

<p class="text-6xl font-extrabold text-pink-500">
<?= $totalDokter; ?>
</p>

<p class="mt-4 text-slate-500">
Jumlah dokter yang tersedia
</p>

</div>

<!-- PASIEN -->
<div class="glass card p-6 md:p-8 rounded-[35px] transition duration-300">
<div class="flex items-center justify-between mb-6">

<h2 class="text-xl font-semibold text-slate-700">
Total Pasien
</h2>

<div class="text-5xl">
😁
</div>

</div>

<p class="text-4xl md:text-6xl font-extrabold text-emerald-500">
<?= $totalPasien; ?>
</p>

<p class="mt-4 text-slate-500">
Jumlah seluruh pasien terdaftar
</p>

</div>

</div>

<!-- WELCOME CARD -->
<div class="glass rounded-[40px] p-6 md:p-10 mt-12">

<div class="flex flex-col md:flex-row items-center justify-between gap-10">

<div>
<h2 class="text-2xl md:text-4xl font-extrabold mb-5">
DentalCare Admin Panel
</h2>
<p class="text-slate-600 text-base md:text-lg leading-relaxed max-w-2xl">
Kelola booking pasien, data dokter, dan sistem klinik gigi dengan tampilan modern dan realtime dashboard.
</p>

</div>

<img src="../assets/image/gigidashboard.jpg" class="w-40 md:w-64 mx-auto rounded-2xl">

</div>

</div>

</div>

</div>

</body>
</html>