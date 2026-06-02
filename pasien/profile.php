<?php
include '../koneksi.php';
session_start();

$id = $_SESSION['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM users WHERE id='$id'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 text-white flex items-center justify-center min-h-screen">

<div class="bg-slate-900 p-10 rounded-3xl border border-slate-800 w-full max-w-lg shadow-2xl">

<div class="text-center">
<img src="../assets/img/default.png"
class="w-32 h-32 rounded-full mx-auto mb-5">

<h1 class="text-3xl font-bold">
<?= $data['nama']; ?>
</h1>

<p class="text-slate-400 mt-2">
<?= $data['email']; ?>
</p>
</div>

</div>

</body>
</html>