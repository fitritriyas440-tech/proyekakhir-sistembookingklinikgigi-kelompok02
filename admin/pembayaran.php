<?php
include '../auth.php';
include '../koneksi.php';


if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

$query = mysqli_query($conn,"
SELECT *
FROM pembayaran
ORDER BY id DESC
");

$totalData = mysqli_num_rows($query);

$totalUang = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT SUM(total_bayar) as total
FROM pembayaran
WHERE status_pembayaran='lunas'
")
);

$totalPasienBayar = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total
FROM pembayaran
WHERE status_pembayaran='lunas'
")
);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Pembayaran</title>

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

<?php include 'sidebar.php'; ?>

<div class="flex-1 p-5 md:p-10 relative z-10">

<div class="mb-12">
<h1 class="text-3xl md:text-5xl font-extrabold mb-3">
Data Pembayaran
</h1>

<p class="text-slate-600 text-base md:text-lg">
Kelola seluruh pembayaran pasien ✨
</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 mb-10">

    <!-- Total Pembayaran -->
    <div class="glass card p-8 rounded-[35px] transition duration-300">

        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-slate-700">
                Total Pembayaran
            </h2>

            <div class="text-5xl">💳</div>
        </div>
 
        <p class="text-3xl md:text-5xl font-extrabold text-cyan-500">
            Rp <?= number_format($totalUang['total'] ?? 0,0,',','.'); ?>
        </p>

        <p class="mt-4 text-slate-500">
            Jumlah seluruh pembayaran pasien
        </p>

    </div>

    <!-- Pasien Sudah Bayar -->
    <div class="glass card p-6 md:p-8 rounded-[35px] transition duration-300">

        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-slate-700">
                Pasien Sudah Bayar
            </h2>

            <div class="text-5xl">👥</div>
        </div>

        <p class="text-3xl md:text-5xl font-extrabold text-emerald-500">
            <?= $totalPasienBayar['total']; ?>
        </p>

        <p class="mt-4 text-slate-500">
            Jumlah pasien yang pembayaran telah dikonfirmasi
        </p>

    </div>

</div>


<div class="glass rounded-[35px] overflow-hidden">

<div class="p-6 border-b border-white/20">

<h2 class="text-2xl md:text-3xl font-bold">
Daftar Pembayaran
</h2>

</div>

<div class="overflow-x-auto w-full">

<table class="min-w-[1000px] md:min-w-full">

<thead class="bg-slate-900 text-white">

<tr>
<th class="">No</th>
<th class="p-3 md:p-5">Pasien</th>
<th class="p-3 md:p-5">Jenis Perawatan</th>
<th class="p-3 md:p-5">Tanggal</th>
<th class="p-3 md:p-5">Metode</th>
<th class="p-3 md:p-5">Total</th>
<th class="p-3 md:p-5">Bukti</th>
<th class="p-3 md:p-5">Status</th>
<th class="p-3 md:p-5">Aksi</th>
</tr>

</thead>

<tbody>

<?php
$no = 1;

while($data = mysqli_fetch_assoc($query)) :
?>

<tr class="border-b border-white/20 hover:bg-white/20 transition">

<td class="p-5 text-center">
<?= $no++; ?>
</td>

<td class="p-5 font-medium">
<?= htmlspecialchars($data['nama_pasien']); ?>
</td>

<td class="p-5">
<?= htmlspecialchars($data['jenis_perawatan']); ?>
</td>

<td class="p-5">
<?= $data['tanggal_pembayaran']; ?>
</td>

<td class="p-5">
<?= htmlspecialchars($data['metode_pembayaran']); ?>
</td>

<td class="p-5">
Rp <?= number_format($data['total_bayar'],0,',','.'); ?>
</td>

<td class="p-5">

<?php if(!empty($data['bukti_pembayaran'])) : ?>

<img
src="../upload/<?= $data['bukti_pembayaran']; ?>"
class="w-16 h-16 md:w-24 md:h-24 object-cover rounded-2xl shadow-md">

<?php else : ?>

<span class="text-red-500 font-semibold">
Tidak Ada
</span>

<?php endif; ?>

</td>

<td class="p-5">

<?php if($data['status_pembayaran'] == 'pending') : ?>

<span class="bg-yellow-100 text-yellow-600 px-4 py-2 rounded-full text-sm font-semibold">
Pending
</span>

<?php elseif($data['status_pembayaran'] == 'lunas') : ?>

<span class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl">
Lunas
</span>

<?php else : ?>

<span class="bg-red-100 text-red-600 px-4 py-2 rounded-full text-sm font-semibold">
Gagal
</span>

<?php endif; ?>

</td>

<td class="p-5">

<?php if($data['status_pembayaran'] == 'pending') : ?>

<a
href="konfirmasi_pembayaran.php?id=<?= $data['id']; ?>"
class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl">
Konfirmasi
</a>

<?php else : ?>

<span class="text-slate-500">-</span>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>
</html>