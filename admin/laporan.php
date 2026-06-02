<?php
include '../auth.php';
include '../koneksi.php';

$data = mysqli_query($conn,"
SELECT booking.*, users.nama, dokter.nama_dokter
FROM booking
JOIN users ON booking.user_id = users.id
JOIN dokter ON booking.dokter_id = dokter.id
ORDER BY booking.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Laporan Booking</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
}
</style>

</head>

<body class="bg-slate-950 text-white p-10">

<div class="flex justify-between items-center mb-10">

    <div>
        <h1 class="text-5xl font-bold text-cyan-400">
            Laporan Booking
            </h1>

        <p class="text-slate-400 mt-3">
            Data seluruh booking pasien klinik gigi
        </p>
    </div>

    <button onclick="window.print()"
    class="bg-cyan-500 hover:bg-cyan-600 px-6 py-4 rounded-2xl font-semibold transition">
        Print Laporan
    </button>

</div>

<div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl">

<table class="w-full">

<thead class="bg-slate-800">

<tr class="text-left">

<th class="p-5">No</th>
<th>Pasien</th>
<th>Dokter</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php $no = 1; ?>
<?php while($d = mysqli_fetch_assoc($data)) : ?>
<tr class="border-b border-slate-800 hover:bg-slate-800 transition">

<td class="p-5">
<?= $no++; ?>
</td>

<td>
<?= $d['nama']; ?>
</td>

<td>
<?= $d['nama_dokter']; ?>
</td>

<td>
<?= $d['tanggal']; ?>
</td>

<td>
<?= $d['jam']; ?>
</td>

<td>

<?php if($d['status'] == 'pending') : ?>

<span class="bg-yellow-500 px-4 py-2 rounded-xl text-sm">
Pending
</span>

<?php elseif($d['status'] == 'selesai') : ?>

<span class="bg-emerald-500 px-4 py-2 rounded-xl text-sm">
Selesai
</span>
<?php else : ?>

<span class="bg-red-500 px-4 py-2 rounded-xl text-sm">
Ditolak
</span>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</body>
</html>