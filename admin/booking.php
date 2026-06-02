<?php
include '../auth.php';
include '../koneksi.php';

$data = mysqli_query($conn,"
SELECT booking.*, users.nama, dokter.nama_dokter
FROM booking
JOIN users ON booking.user_id = users.id
JOIN dokter ON booking.dokter_id = dokter.id
ORDER BY booking.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Booking</title>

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

<div class="flex flex-col md:flex-row justify-between md:items-center gap-5 mb-12">

<div>

<h1 class="text-5xl font-extrabold text-cyan-500 mb-3">
Data Booking
</h1>

<p class="text-slate-600 text-lg">
Kelola seluruh booking pasien DentalCare ✨
</p>

</div>

<a href="dashboard.php"
class="glass px-8 py-4 rounded-2xl font-semibold hover:scale-105 transition">
← Kembali
</a>

</div>

<div class="glass rounded-[40px] overflow-hidden">

<table class="w-full">

<thead class="bg-white/40 text-slate-700">

<tr>

<th class="p-6 text-left font-bold">
Pasien
</th>

<th class="font-bold">
Dokter
</th>

<th class="font-bold">
Tanggal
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
<?= $d['nama']; ?>
</td>

<td class="text-slate-600">
<?= $d['nama_dokter']; ?>
</td>

<td class="text-slate-600">
<?= $d['tanggal_booking']; ?>
</td>

<td class="py-6">

<?php
$status = strtolower($d['status']);
?>

<?php if($status == 'pending') : ?>

<a
href="konfirmasi.php?id=<?= $d['id']; ?>"
class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-2xl text-sm font-semibold transition shadow">
Konfirmasi
</a>

<?php elseif($status == 'terkonfirmasi') : ?>

<span class="bg-emerald-500 text-white px-5 py-2 rounded-full text-sm font-semibold shadow">
Terkonfirmasi
</span>

<?php elseif($status == 'selesai') : ?>

<span class="bg-cyan-500 text-white px-5 py-2 rounded-full text-sm font-semibold shadow">
Selesai
</span>

<?php else : ?>

<span class="bg-slate-500 text-white px-5 py-2 rounded-full text-sm font-semibold shadow">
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