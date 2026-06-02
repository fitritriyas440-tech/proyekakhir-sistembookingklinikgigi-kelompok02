<?php
include '../auth.php';
include '../koneksi.php';

$dokter = mysqli_query($conn,"SELECT * FROM dokter");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Booking Dokter</title>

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

<body class="min-h-screen p-10 relative text-slate-800">

<div class="blur1"></div>
<div class="blur2"></div>

<div class="max-w-7xl mx-auto relative z-10">

<!-- HEADER -->
<div class="flex flex-col md:flex-row justify-between md:items-center mb-14 gap-5">

<div>

<h1 class="text-5xl font-extrabold text-cyan-500">
Booking Dokter
</h1>

<p class="text-slate-600 mt-4 text-lg">
Pilih dokter dan jadwal praktik terbaik ✨
</p>

</div>

<a href="dashboard.php"
class="glass px-8 py-4 rounded-2xl font-semibold hover:scale-105 transition">
← Kembali
</a>

</div>

<!-- CARD GRID -->
<div class="grid md:grid-cols-3 gap-10">

<?php while($d = mysqli_fetch_assoc($dokter)) : ?>

<?php

$today = date('Y-m-d');

$bookingDokter = mysqli_query($conn,"
SELECT COUNT(*) as total
FROM booking
WHERE dokter_id='".$d['id']."'
AND tanggal_booking='$today'
");

$dataBooking = mysqli_fetch_assoc($bookingDokter);

$sisaKuota = $d['kuota'] - $dataBooking['total'];

if($sisaKuota < 0){
    $sisaKuota = 0;
}

?>

<div class="glass card rounded-[35px] overflow-hidden transition duration-300">

<!-- FOTO -->
<div class="relative">

<img
src="../upload/<?= $d['foto']; ?>"
class="w-full h-80 object-cover">

<div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>

</div>

<!-- CONTENT -->
<div class="p-8">

<h2 class="text-3xl font-extrabold mb-2 text-slate-800">
<?= $d['nama_dokter']; ?>
</h2>

<p class="text-cyan-500 font-semibold mb-6 text-lg">
<?= $d['spesialis']; ?>
</p>

<!-- INFO -->
<div class="space-y-4 text-slate-600">

<div class="flex items-center gap-3">
<span class="text-xl">📅</span>
<span>Senin - Minggu</span>
</div>

<div class="flex items-center gap-3">
<span class="text-xl">🕒</span>
<span><?= $d['jam_shift']; ?></span>
</div>

<div class="flex items-center gap-3">
<span class="text-xl">👥</span>
<span>
Kuota Hari Ini:
<b class="text-cyan-500">
<?= $sisaKuota; ?>
</b>
/ <?= $d['kuota']; ?>
</span>
</div>

</div>

<!-- FORM -->
<form action="proses_booking.php" method="POST" class="mt-8 space-y-5">

<input
type="hidden"
name="dokter_id"
value="<?= $d['id']; ?>">

<!-- TANGGAL -->
<div>

<label class="block mb-2 font-semibold text-slate-700">
Tanggal Booking
</label>

<input
type="date"
name="tanggal"
required
min="<?= date('Y-m-d'); ?>"
class="w-full bg-white/70 border border-white rounded-2xl p-4 outline-none focus:ring-4 focus:ring-cyan-200 transition">

</div>

<!-- KELUHAN -->
<div>

<label class="block mb-2 font-semibold text-slate-700">
Keluhan
</label>

<textarea
name="keluhan"
placeholder="Tulis keluhan pasien..."
required
class="w-full bg-white/70 border border-white rounded-2xl p-4 h-32 outline-none focus:ring-4 focus:ring-cyan-200 transition"></textarea>
<!-- LAYANAN -->
<div>

<label class="block mb-2 font-semibold text-slate-700">
Layanan
</label>

<select
name="layanan"
required
class="w-full bg-white/70 border border-white rounded-2xl p-4 outline-none focus:ring-4 focus:ring-cyan-200 transition">

<option value="">-- Pilih Layanan --</option>
<option value="Pemeriksaan">Konsultasi</option>
<option value="Scaling">Scaling</option>
<option value="Tambal Gigi">Tambal Gigi</option>
<option value="Cabut Gigi Anak">Cabut Gigi Anak</option>
<option value="Cabut Gigi Dewasa">Cabut Gigi Dewasa</option>
<option value="Behel Gigi Biasa">Behel Gigi Biasa</option>
<option value="Behel Gigi Biasa">Behel Gigi Premium</option>
</select>

</div>
</div>

<?php if($sisaKuota > 0 ) : ?>

<button
class="w-full bg-cyan-400 hover:bg-cyan-500 text-white p-4 rounded-2xl font-bold text-lg transition shadow-xl">

Booking Sekarang

</button>

<?php else : ?>

<button
disabled
class="w-full bg-red-400 text-white p-4 rounded-2xl font-bold text-lg cursor-not-allowed">

Kuota Penuh

</button>

<?php endif; ?>

</form>

</div>

</div>

<?php endwhile; ?>

</div>

</div>

</body>
</html>