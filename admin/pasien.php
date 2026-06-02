<?php
include '../koneksi.php';

$data = mysqli_query($conn,
"SELECT
booking.id,
users.nama,
users.email,
booking.keluhan,
dokter.nama_dokter
FROM booking
JOIN users ON booking.user_id = users.id
JOIN dokter ON booking.dokter_id = dokter.id
WHERE booking.status='selesai'
ORDER BY booking.id DESC
");
$totalPasien = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Pasien</title>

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
Data Pasien
</h1>

<p class="text-slate-600 text-lg">
Daftar pasien yang bookingnya telah disetujui ✨
</p>

</div>

<a href="dashboard.php"
class="glass px-8 py-4 rounded-2xl font-semibold hover:scale-105 transition">
← Kembali
</a>

</div>

<!-- TOTAL CARD -->
<div class="glass rounded-[35px] p-8 mb-10">

<div class="flex items-center justify-between">

<div>

<h2 class="text-2xl font-bold text-slate-700 mb-3">
Total Pasien
</h2>

<p class="text-slate-500">
Jumlah pasien yang sudah diterima admin
</p>

</div>

<div class="text-right">

<p class="text-6xl font-extrabold text-cyan-500">
<?= $totalPasien; ?>
</p>

</div>

</div>

</div>

<!-- TABLE -->
<div class="glass rounded-[40px] overflow-hidden">

<table class="w-full">

<thead class="bg-white/40 text-slate-700">
<tr>

<th class="p-6 text-left font-bold">
Nama Pasien
</th>

<th class="font-bold">
Keluhan
</th>

<th class="font-bold">
Dokter
</th>

<th class="font-bold">
Email
</th>
<th class="font-bold">
Aksi
</th>

</tr>


</thead>

<tbody>

<?php if(mysqli_num_rows($data)>0) : ?>

<?php while($d=mysqli_fetch_assoc($data)) : ?>

<tr class="border-b border-white/30 hover:bg-white/20 transition">

<td class="p-6 font-semibold text-slate-700">
<?= $d['nama']; ?>
</td>

<td class="text-slate-600 p-6">
<?= $d['keluhan']; ?>
</td>

<td class="text-slate-600 p-6">
<?= $d['nama_dokter']; ?>
</td>

<td class="text-slate-600">
<?= $d['email']; ?>
</td>

<td class="text-center">

<a
href="hapus_pasien.php?id=<?= $d['id']; ?>"
onclick="return confirm('Yakin ingin menghapus data pasien ini?')"
class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl font-semibold transition">

Hapus

</a>

</td>

</tr>

<?php endwhile; ?>

<?php else : ?>

<tr>

<td colspan="5" class="p-10 text-center">

<div class="flex flex-col items-center">

<div class="text-6xl mb-4">
😢
</div>

<p class="text-red-400 font-semibold text-lg">
Tidak ada data pasien
</p>

<p class="text-slate-500 mt-2">
Belum ada booking yang disetujui admin
</p>

</div>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>