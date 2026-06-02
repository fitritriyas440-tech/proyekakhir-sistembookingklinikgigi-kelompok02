<?php
include '../auth.php';
include '../koneksi.php';

$layanan = isset($_GET['layanan']) ? $_GET['layanan'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Layanan Klinik</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gradient-to-b from-slate-100 to-slate-200 min-h-screen text-slate-700">

<!-- HEADER -->
<div class="sticky top-0 z-50 backdrop-blur bg-white/70 border-b border-slate-200">

<div class="max-w-7xl mx-auto flex justify-between items-center p-5">

<h1 class="text-2xl md:text-3xl font-bold tracking-tight text-cyan-600">
Layanan klinik
</h1>

<a href="dashboard.php"
class="px-5 py-2 rounded-full bg-cyan-500 text-white font-semibold shadow-md hover:bg-cyan-600 transition">
Kembali
</a>

</div>
</div>


<!-- CONTENT -->
<div class="max-w-6xl mx-auto p-6 space-y-12">


<!-- ================= ORTODONTI ================= -->
<section class="bg-white/60 backdrop-blur rounded-3xl p-6 shadow-sm border border-slate-200">

<h2 class="text-xl font-semibold text-cyan-600 mb-6">
Ortodonti
</h2>

<div class="grid md:grid-cols-2 gap-6">

    <!-- CARD -->
    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
        <div class="text-3xl mb-3">💎</div>
        <h3 class="text-xl font-bold">Behel Gigi Biasa</h3>
        <p class="text-sm text-slate-500 mt-1">Pemasangan behel standar</p>

        <div class="mt-4 text-cyan-600 font-bold text-xl">
            Rp 2.500.000
        </div>

        <a href="booking.php?layanan=behel_biasa"
        class="mt-5 inline-block w-full text-center py-2 rounded-full bg-cyan-500 text-white font-medium hover:bg-cyan-600 transition">
            Booking langsung
        </a>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
        <div class="text-3xl mb-3">👑</div>
        <h3 class="text-xl font-bold">Behel Premium</h3>
        <p class="text-sm text-slate-500 mt-1">Lebih nyaman & estetik</p>

        <div class="mt-4 text-cyan-600 font-bold text-xl">
            Rp 5.000.000
        </div>

        <a href="booking.php?layanan=behel_premium"
        class="mt-5 inline-block w-full text-center py-2 rounded-full bg-cyan-500 text-white font-medium hover:bg-cyan-600 transition">
            Booking langsung
        </a>
    </div>

</div>
</section>


<!-- ================= BEDAH GIGI ================= -->
<section class="bg-white/60 backdrop-blur rounded-3xl p-6 shadow-sm border border-slate-200">

<h2 class="text-xl font-semibold text-cyan-600 mb-6">
Bedah Gigi
</h2>

<div class="grid md:grid-cols-2 gap-6">

    <!-- CARD -->
    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
        <div class="text-3xl mb-3">🩺</div>
        <h3 class="text-xl font-bold">Cabut Gigi Dewasa</h3>
        <p class="text-sm text-slate-500 mt-1">Pencabutan gigi permanen</p>

        <div class="mt-4 text-cyan-600 font-bold text-xl">
            Rp 250.000
        </div>

        <a href="booking.php?layanan=cabut_dewasa"
        class="mt-5 inline-block w-full text-center py-2 rounded-full bg-cyan-500 text-white font-medium hover:bg-cyan-600 transition">
            Booking langsung
        </a>
    </div>

</div>
</section>


<!-- ================= GIGI ANAK ================= -->
<section class="bg-white/60 backdrop-blur rounded-3xl p-6 shadow-sm border border-slate-200">

<h2 class="text-xl font-semibold text-cyan-600 mb-6">
Gigi Anak
</h2>

<div class="grid md:grid-cols-2 lg:grid-cols-2 gap-6">

    <!-- CARD -->
    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
        <div class="text-3xl mb-3">🦷</div>
        <h3 class="text-xl font-bold">Konsultasi Umum</h3>
        <p class="text-sm text-slate-500 mt-1">Pemeriksaan awal</p>

        <div class="mt-4 text-cyan-600 font-bold text-xl">
            Rp 50.000
        </div>

        <a href="booking.php?layanan=konsultasi"
        class="mt-5 inline-block w-full text-center py-2 rounded-full bg-cyan-500 text-white font-medium hover:bg-cyan-600 transition">
            Booking langsung
        </a>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
        <div class="text-3xl mb-3">✨</div>
        <h3 class="text-xl font-bold">Tambal Gigi</h3>
        <p class="text-sm text-slate-500 mt-1">Perawatan gigi berlubang</p>

        <div class="mt-4 text-cyan-600 font-bold text-xl">
            Rp 150.000
        </div>

        <a href="booking.php?layanan=tambal"
        class="mt-5 inline-block w-full text-center py-2 rounded-full bg-cyan-500 text-white font-medium hover:bg-cyan-600 transition">
            Booking langsung
        </a>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
        <div class="text-3xl mb-3">👶</div>
        <h3 class="text-xl font-bold">Cabut Gigi Susu</h3>
        <p class="text-sm text-slate-500 mt-1">Untuk anak-anak</p>

        <div class="mt-4 text-cyan-600 font-bold text-xl">
            Rp 200.000
        </div>

        <a href="booking.php?layanan=cabut_susu"
        class="mt-5 inline-block w-full text-center py-2 rounded-full bg-cyan-500 text-white font-medium hover:bg-cyan-600 transition">
            Booking langsung
        </a>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
        <div class="text-3xl mb-3">😁</div>
        <h3 class="text-xl font-bold">Scaling Gigi</h3>
        <p class="text-sm text-slate-500 mt-1">Pembersihan karang gigi</p>

        <div class="mt-4 text-cyan-600 font-bold text-xl">
            Rp 400.000
        </div>

        <a href="booking.php?layanan=scaling"
        class="mt-5 inline-block w-full text-center py-2 rounded-full bg-cyan-500 text-white font-medium hover:bg-cyan-600 transition">
            Booking langsung
        </a>
    </div>

</div>
</section>

</div>

</body>
</html>