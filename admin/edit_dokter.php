<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM dokter WHERE id='$id'")
);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $spesialis = $_POST['spesialis'];
    $jadwal = $_POST['jadwal'];

    if(!empty($_FILES['foto']['name'])){

        $foto = time().'_'.$_FILES['foto']['name'];
        $tmp  = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp,"../upload/".$foto);

        mysqli_query($conn,"
        UPDATE dokter SET
        nama_dokter='$nama',
        spesialis='$spesialis',
        jadwal='$jadwal',
        foto='$foto'
        WHERE id='$id'
        ");

    }else{

        mysqli_query($conn,"
        UPDATE dokter SET
        nama_dokter='$nama',
        spesialis='$spesialis',
        jadwal='$jadwal'
        WHERE id='$id'
        ");

    }

    header("Location: dokter.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Dokter</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-slate-100 min-h-screen p-10">

<div class="max-w-2xl mx-auto bg-white p-10 rounded-3xl shadow-lg">

<h1 class="text-3xl font-bold mb-8 text-cyan-500">
Edit Dokter
</h1>

<form method="POST" enctype="multipart/form-data" class="space-y-5">

<div>
<label class="font-semibold">Nama Dokter</label>

<input
type="text"
name="nama"
value="<?= $data['nama_dokter']; ?>"
required
class="w-full border rounded-xl p-3">
</div>

<div>
<label class="font-semibold">Spesialis</label>

<input
type="text"
name="spesialis"
value="<?= $data['spesialis']; ?>"
required
class="w-full border rounded-xl p-3">
</div>

<div>
<label class="font-semibold">Jadwal</label>

<input
type="text"
name="jadwal"
value="<?= $data['jadwal']; ?>"
required
class="w-full border rounded-xl p-3">
</div>

<div>
<label class="font-semibold">Foto Saat Ini</label>

<img
src="../upload/<?= $data['foto']; ?>"
class="w-28 h-28 object-cover rounded-xl mt-2">
</div>

<div>
<label class="font-semibold">Ganti Foto (Opsional)</label>

<input
type="file"
name="foto"
class="w-full border rounded-xl p-3">
</div>

<div class="flex gap-3">

<button
type="submit"
name="update"
class="bg-cyan-500 hover:bg-cyan-600 text-white px-6 py-3 rounded-xl">

Update

</button>

<a
href="dokter.php"
class="bg-slate-500 hover:bg-slate-600 text-white px-6 py-3 rounded-xl">

Kembali

</a>

</div>

</form>

</div>

</body>
</html>