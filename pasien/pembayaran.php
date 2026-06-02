<?php
include '../auth.php';
include '../koneksi.php';
?>
<?php
$booking_id = $_GET['id'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-3xl shadow-xl">

<h1 class="text-3xl font-bold text-cyan-500 mb-6">
Pembayaran Booking
</h1>
    <a href="dashboard.php"
    class="bg-cyan-500 hover:bg-cyan-600 text-white px-5 py-3 rounded-xl font-semibold transition shadow-md">
        Kembali
    </a>


<form action="proses_pembayaran.php" method="POST" enctype="multipart/form-data" class="space-y-5">
<input type="hidden" name="booking_id" value="<?= $booking_id; ?>">
<div>
<label class="font-semibold block mb-2">Nama Pasien</label>
<input
type="text"
name="nama_pasien"
required
placeholder="Masukkan nama pasien"
class="w-full p-4 rounded-2xl border">
</div>

<div>
<label class="font-semibold block mb-2">Jenis Perawatan</label>

<select
id="jenis_perawatan"
name="jenis_perawatan"
class="w-full p-4 rounded-2xl border"
onchange="hitungBiaya()">
<option value="">-- Pilih --</option>
<option value="Konsultasi Umum" data-harga="50000">Konsultasi Umum - Rp 50.000</option>
<option value="Tambal Gigi" data-harga="150000">Tambal Gigi - Rp 150.000</option>
<option value="Cabut Gigi Susu" data-harga="200000">Cabut Gigi Susu - Rp 200.000</option>
<option value="Cabut Gigi Dewasa" data-harga="250000">Cabut Gigi Dewasa - Rp 250.000</option>
<option value="Scaling Gigi" data-harga="400000">Scaling Gigi - Rp 400.000</option>
<option value="Behel Gigi Biasa" data-harga="2500000">Behel Gigi Biasa - Rp 2.500.000</option>
<option value="Behel Gigi Premium" data-harga="5000000">Behel Gigi Premium - Rp 5.000.000</option>

</select>
</div>

<div>
<label class="font-semibold block mb-2">Metode Pembayaran</label>

<select
name="metode_pembayaran"
required
class="w-full p-4 rounded-2xl border">

<option value="">-- Pilih --</option>
<option value="Transfer Bank">Transfer Bank</option>
<option value="E-Wallet">E-Wallet</option>
<option value="QRIS">QRIS</option>

</select>
</div>

<div>
<label class="font-semibold block mb-2">Total Bayar</label>

<input
type="number"
id="total_bayar"
name="total_bayar"
readonly
class="w-full p-4 rounded-2xl border bg-slate-100">
</div>

<div>
<label class="font-semibold block mb-2">Upload Bukti</label>

<input
type="file"
name="bukti"
required
class="w-full p-4 rounded-2xl border">
</div>

<button
type="submit"
name="bayar"
class="w-full bg-cyan-500 hover:bg-cyan-600 text-white p-4 rounded-2xl font-semibold">
Bayar Sekarang
</button>

</form>

</div>

<script>
function hitungBiaya() {
    let select = document.getElementById("jenis_perawatan");
    let harga = select.options[select.selectedIndex].getAttribute("data-harga");

    document.getElementById("total_bayar").value = harga;
}

window.onload = hitungBiaya;
</script>

</body>
</html>