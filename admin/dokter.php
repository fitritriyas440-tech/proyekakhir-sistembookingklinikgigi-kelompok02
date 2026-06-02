<?php
include '../koneksi.php';

if(isset($_POST['tambah'])){

$nama = $_POST['nama'];
$spesialis = $_POST['spesialis'];
$jadwal = $_POST['jadwal'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

$folder = "../upload/";

$namaFoto = time().'_'.$foto;

move_uploaded_file($tmp, $folder.$namaFoto);
mysqli_query($conn,"INSERT INTO dokter
(nama_dokter,spesialis,jadwal,foto)
VALUES
('$nama','$spesialis','$jadwal','$namaFoto')");
}

$data = mysqli_query($conn,"SELECT * FROM dokter");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Dokter</title>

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
Data Dokter
</h1>

<p class="text-slate-600 text-lg">
Kelola data dokter DentalCare ✨
</p>

</div>

<a href="dashboard.php"
class="glass px-8 py-4 rounded-2xl font-semibold hover:scale-105 transition">
← Kembali
</a>

</div>

<!-- FORM -->
<div class="glass rounded-[40px] p-10 mb-10">

<h2 class="text-3xl font-bold mb-8 text-slate-700">
Tambah Dokter
</h2>

<form method="POST" enctype="multipart/form-data" class="grid md:grid-cols-5 gap-5">

<!-- NAMA -->
<div>

<label class="block mb-2 font-semibold text-slate-700">
Nama Dokter
</label>

<input
type="text"
name="nama"
placeholder="Masukkan nama dokter"
required
class="w-full bg-white/70 border border-white rounded-2xl p-4 outline-none focus:ring-4 focus:ring-cyan-200 transition">

</div>
<!-- SPESIALIS -->
<div>

<label class="block mb-2 font-semibold text-slate-700">
Spesialis
</label>

<input
type="text"
name="spesialis"
placeholder="Masukkan spesialis"
required
class="w-full bg-white/70 border border-white rounded-2xl p-4 outline-none focus:ring-4 focus:ring-cyan-200 transition">

</div>

<!-- JADWAL -->
<div>

<label class="block mb-2 font-semibold text-slate-700">
Jadwal
</label>

<input
type="text"
name="jadwal"
placeholder="Contoh: Senin - Minggu"
required
class="w-full bg-white/70 border border-white rounded-2xl p-4 outline-none focus:ring-4 focus:ring-cyan-200 transition">

</div>
<!-- FOTO -->
<div>

<label class="block mb-2 font-semibold text-slate-700">
Foto Dokter
</label>

<input
type="file"
name="foto"
required
class="w-full bg-white/70 border border-white rounded-2xl p-4">

</div>
<!-- BUTTON -->
<div class="flex items-end">

<button
name="tambah"
class="w-full bg-cyan-400 hover:bg-cyan-500 text-white p-4 rounded-2xl font-bold transition shadow-xl">

Tambah

</button>

</div>

</form>

</div>

<!-- TABLE -->
<div class="glass rounded-[40px] overflow-hidden">

<div class="overflow-x-auto">

<table class="min-w-[800px] w-full">

<thead class="bg-white/40 text-slate-700">

<tr>

<th class="p-6 text-left font-bold whitespace-nowrap">
Nama Dokter
</th>
<th class="font-bold">
Foto
</th>
<th class="font-bold">
Spesialis
</th>

<th class="font-bold">
Jadwal
</th>

<th class="font-bold">
Aksi
</th>

</tr>

</thead>

<tbody>

<?php while($d=mysqli_fetch_assoc($data)) : ?>

<tr class="border-b border-white/30 hover:bg-white/20 transition">

<td class="p-6 font-semibold text-slate-700 whitespace-nowrap">
<?= $d['nama_dokter']; ?>
</td>
<td>
<img 
src="../upload/<?= $d['foto']; ?>"
class="w-20 h-20 object-cover rounded-2xl">
</td>
<td class="text-slate-600 whitespace-nowrap">
<?= $d['spesialis']; ?>
</td>

<td class="text-slate-600 whitespace-nowrap">
<?= $d['jadwal']; ?>
</td>

<td class="p-4 text-center">

<div class="flex flex-col md:flex-row gap-2 justify-center items-center">

<a
href="edit_dokter.php?id=<?= $d['id']; ?>"
class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-xl font-semibold transition whitespace-nowrap">

Edit

</a>

<a
href="hapus_dokter.php?id=<?= $d['id']; ?>"
onclick="return confirm('Yakin ingin menghapus dokter ini?')"
class="bg-red-400 hover:bg-red-500 text-white px-4 py-2 rounded-xl font-semibold transition whitespace-nowrap">

Hapus

</a>

</div>

</td>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>