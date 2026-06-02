<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    /*
    ========================
    VALIDASI
    ========================
    */

    // cek kosong
    if(empty($email) || empty($password)){

        $error = "Email dan password wajib diisi!";

    }

    // validasi password
    elseif(
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ){

        $error = "Password minimal 8 karakter dan harus mengandung huruf besar, huruf kecil, serta angka!";

    }

    else{

        /*
        ========================
        CEK USER
        ========================
        */

        $query = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($query) > 0){

            $data = mysqli_fetch_assoc($query);

            /*
            ========================
            VERIFIKASI PASSWORD
            ========================
            */

            if(password_verify($password, $data['password'])){

                session_regenerate_id(true);

                /*
                ========================
                SESSION
                ========================
                */

                $_SESSION['login'] = true;
                $_SESSION['id'] = $data['id'];
                $_SESSION['nama'] = $data['nama'];
                $_SESSION['role'] = $data['ROLE'];

                /*
                ========================
                REDIRECT ROLE
                ========================
                */

                if($data['ROLE'] == 'admin'){

                    header("Location: admin/dashboard.php");

                }else{

                    header("Location: pasien/dashboard.php");

                }

                exit;

            }else{

                $error = "Password salah!";

            }

        }else{

            $error = "Email tidak ditemukan!";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | DentalCare</title>


<script src="https://cdn.tailwindcss.com"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

body{
font-family:'Poppins',sans-serif;
background: linear-gradient(to bottom right,#dff9fb,#f5f7ff,#e0f7fa);
overflow:hidden;
}

.blur1{
position:absolute;
width:400px;
height:400px;
background:#67e8f9;
filter:blur(120px);
opacity:0.4;
border-radius:9999px;
top:-100px;
left:-100px;
}

.blur2{
position:absolute;
width:350px;
height:350px;
background:#c4b5fd;
filter:blur(120px);
opacity:0.4;
border-radius:9999px;
bottom:-100px;
right:-100px;
}

.glass{
background: rgba(255,255,255,0.55);
backdrop-filter: blur(15px);
border:1px solid rgba(255,255,255,0.3);
box-shadow:0 10px 40px rgba(0,0,0,0.08);
}

</style>

</head>

<body class="min-h-screen flex items-center justify-center px-5 relative">

<div class="blur1"></div>
<div class="blur2"></div>

<div class="glass w-full max-w-md rounded-[40px] p-10 relative z-10">

<div class="text-center mb-10">

<h1 class="text-5xl font-extrabold text-cyan-500 mb-3">
DentalCare
</h1>

<p class="text-slate-600">
Login untuk melanjutkan booking dokter gigi
</p>

</div>

<?php if(isset($error)) : ?>

<div class="bg-red-100 text-red-500 p-4 rounded-2xl mb-5 text-center">
<?= $error; ?>
</div>

<?php endif; ?>

<form method="POST" class="space-y-5">

<!-- EMAIL -->
<div>

<label class="text-slate-700 font-medium block mb-2">
Email
</label>

<input
type="email"
name="email"
placeholder="Masukkan email"
required
class="w-full p-4 rounded-2xl bg-white/70 border border-white outline-none focus:ring-4 focus:ring-cyan-200 transition">

</div>

<!-- PASSWORD -->
<div>

<label class="text-slate-700 font-medium block mb-2">
Password
</label>

<input
type="password"
name="password"
placeholder="Masukkan password"
required
class="w-full p-4 rounded-2xl bg-white/70 border border-white outline-none focus:ring-4 focus:ring-cyan-200 transition">
<div class="flex items-center gap-2 mt-2">
    <input type="checkbox" onclick="togglePassword()">
    <span class="text-sm text-slate-600">Lihat Password</span>

</div>
</div>

<!-- BUTTON -->
<button
name="login"
class="w-full bg-cyan-400 hover:bg-cyan-500 text-white p-4 rounded-2xl font-semibold text-lg transition shadow-xl">
Masuk
</button>

<a href="index.php"
class="block text-center mt-4 text-cyan-600 hover:underline font-medium">
← Kembali ke Home
</a>

</form>
</div>
<script>
function togglePassword(){

    const password = document.querySelector('input[name="password"]');

    if(password.type === "password"){

        password.type = "text";

    }else{

        password.type = "password";

    }
}
</script>
</body>
</html>