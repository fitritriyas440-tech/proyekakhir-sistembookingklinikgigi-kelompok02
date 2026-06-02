<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DentalCare | Modern Dental Clinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">


<body class="bg-gradient-to-br from-cyan-50 via-slate-50 to-cyan-50 text-slate-800 overflow-x-hidden">

<!-- AMBIENT BLOBS -->
<div class="fixed top-[-150px] left-[-150px] w-[500px] h-[500px] bg-cyan-200 rounded-full blur-[120px] opacity-30 pointer-events-none z-0"></div>
<div class="fixed bottom-[-100px] right-[-100px] w-[400px] h-[400px] bg-violet-200 rounded-full blur-[120px] opacity-25 pointer-events-none z-0"></div>
<div class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] h-[300px] bg-emerald-200 rounded-full blur-[100px] opacity-20 pointer-events-none z-0"></div>

<!-- ===== NAVBAR ===== -->
<nav class="fixed top-0 w-full z-50 px-6 md:px-10 py-4">
  <div id="nav-inner" class="max-w-7xl mx-auto bg-white/70 backdrop-blur-xl border border-white/60 shadow-sm rounded-full px-6 md:px-8 py-3.5 flex justify-between items-center transition-all duration-300">
    <a href="#home" class="font-serif text-2xl font-extrabold text-cyan-600 flex items-center gap-1 no-underline">
      DentalCare
      <span class="w-2 h-2 rounded-full bg-cyan-400 mb-3 inline-block"></span>
    </a>
    <div class="hidden md:flex items-center gap-1">
      <a href="#home"    class="text-slate-600 hover:text-cyan-600 hover:bg-cyan-50 transition px-4 py-2 rounded-full text-sm font-medium">Beranda</a>
      <a href="#layanan" class="text-slate-600 hover:text-cyan-600 hover:bg-cyan-50 transition px-4 py-2 rounded-full text-sm font-medium">Layanan</a>
      <a href="#proses"  class="text-slate-600 hover:text-cyan-600 hover:bg-cyan-50 transition px-4 py-2 rounded-full text-sm font-medium">Proses</a>
      <a href="#about"   class="text-slate-600 hover:text-cyan-600 hover:bg-cyan-50 transition px-4 py-2 rounded-full text-sm font-medium">Tentang</a>
      <a href="login.php"    class="text-slate-600 hover:text-cyan-600 hover:bg-cyan-50 transition px-4 py-2 rounded-full text-sm font-medium ml-2">Masuk</a>
      <a href="register.php" class="bg-cyan-500 hover:bg-cyan-600 text-white px-5 py-2.5 rounded-full text-sm font-semibold transition shadow-lg shadow-cyan-500/30 hover:shadow-cyan-500/50 hover:-translate-y-0.5">Daftar Gratis</a>
    </div>
  </div>
</nav>

<!-- ===== HERO ===== -->
<section id="home" class="relative min-h-screen flex items-center px-6 md:px-10 pt-28 pb-16 z-10">
  <div class="max-w-7xl mx-auto w-full grid md:grid-cols-2 gap-16 items-center">

    <!-- LEFT -->
    <div>
      <!-- Badge -->
      <div class="inline-flex items-center gap-2 bg-cyan-500/10 border border-cyan-500/25 text-cyan-700 text-xs font-bold px-4 py-2 rounded-full mb-7 tracking-wide">
        <span class="w-2 h-2 rounded-full bg-cyan-500 animate-pulse"></span>
        Sistem Booking Online Terpercaya
      </div>

      <h1 class="font-serif text-6xl md:text-7xl font-extrabold leading-[1.05] tracking-tight text-slate-900 mb-6">
        Senyum Sehat,<br>
        Hidup <span class="text-cyan-500 relative">Bahagia<span class="absolute bottom-1 left-0 w-full h-[3px] bg-gradient-to-r from-cyan-400 to-cyan-200 rounded-full"></span></span>
      </h1>

      <p class="text-lg text-slate-500 leading-relaxed mb-10 max-w-md">
        Booking dokter gigi secara online dengan tampilan premium, proses cepat, dan pengalaman pasien yang menyenangkan — tersedia kapan saja.
      </p>

      <div class="flex flex-wrap gap-4">
        <a href="register.php" class="bg-cyan-500 hover:bg-cyan-600 text-white px-9 py-4 rounded-full text-base font-semibold transition shadow-xl shadow-cyan-500/40 hover:shadow-cyan-500/55 hover:-translate-y-0.5">Mulai Booking Sekarang</a>
        <a href="login.php" class="flex items-center gap-2 bg-white/70 backdrop-blur-sm border border-cyan-500/25 text-slate-700 hover:text-cyan-600 hover:border-cyan-400 px-9 py-4 rounded-full text-base font-semibold transition hover:-translate-y-0.5">
          <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
          Login 
        </a>
      </div>

      <!-- Stats -->
      <div class="flex gap-8 mt-12 pt-8 border-t border-cyan-500/15">
        <div>
          <div class="font-serif text-3xl font-bold text-slate-900 tracking-tight">5K<span class="text-cyan-500">+</span></div>
          <div class="text-xs text-slate-400 font-medium mt-0.5">Pasien Puas</div>
        </div>
        <div>
          <div class="font-serif text-3xl font-bold text-slate-900 tracking-tight">3<span class="text-cyan-500">+</span></div>
          <div class="text-xs text-slate-400 font-medium mt-0.5">Dokter Spesialis</div>
        </div>
        <div>
          <div class="font-serif text-3xl font-bold text-slate-900 tracking-tight">4.9<span class="text-cyan-500">★</span></div>
          <div class="text-xs text-slate-400 font-medium mt-0.5">Rating Google</div>
        </div>
      </div>
    </div>


  <!-- RIGHT -->
<div class="relative hidden md:flex justify-center items-end">

  <!-- Aura -->
  <div class="absolute bottom-0 w-[440px] h-[440px] bg-cyan-300/20 rounded-full blur-3xl"></div>
  <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[300px] h-[80px] bg-cyan-400/20 blur-2xl rounded-full"></div>

  <!-- Foto -->
  <img src="assets/image/dokter.png"
       alt="Dokter DentalCare"
       class="relative z-10 h-[580px] w-auto object-cover object-top
              [mask-image:radial-gradient(ellipse_75%_85%_at_50%_35%,black_45%,transparent_100%)]
              drop-shadow-[0_0_60px_rgba(6,182,212,0.4)]
              saturate-110">

</div>

  </div>
</section>

<!-- ===== SERVICES ===== -->
<section id="layanan" class="relative py-24 px-6 md:px-10 z-10">
  <div class="section-head text-center mb-16 reveal">
    <span class="inline-block text-xs font-bold tracking-[3px] uppercase text-cyan-600 mb-3">Layanan Kami</span>
    <h2 class="font-serif text-5xl font-extrabold tracking-tight text-slate-900 mb-4">Perawatan <span class="text-cyan-500">Terlengkap</span></h2>
    <p class="text-slate-500 text-base max-w-md mx-auto leading-relaxed">Dari pemeriksaan rutin hingga estetika gigi, semua tersedia dengan standar klinik internasional.</p>
  </div>

  <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-7">

    <!-- Card 1 -->
    <div class="relative bg-white/65 backdrop-blur-xl border border-white/80 rounded-3xl p-10 overflow-hidden card-hover service-line reveal delay-1 cursor-default">
      <span class="absolute top-6 right-6 bg-cyan-500/10 text-cyan-700 text-[11px] font-bold px-3 py-1 rounded-full tracking-wide">Populer</span>
      <div class="w-16 h-16 bg-gradient-to-br from-cyan-50 to-cyan-100 border border-cyan-200/50 rounded-2xl flex items-center justify-center text-3xl mb-7">🦷</div>
      <h3 class="font-serif text-xl font-bold text-slate-900 mb-3">Pemeriksaan Gigi</h3>
      <p class="text-slate-500 text-sm leading-relaxed mb-6">Pemeriksaan menyeluruh kesehatan gigi dan mulut oleh dokter berpengalaman dengan peralatan diagnostik modern.</p>
      <a href="register.php" class="inline-flex items-center gap-1.5 text-sm font-semibold text-cyan-600 hover:gap-3 transition-all">Booking sekarang <span>→</span></a>
    </div>

    <!-- Card 2 -->
    <div class="relative bg-white/65 backdrop-blur-xl border border-white/80 rounded-3xl p-10 overflow-hidden card-hover service-line reveal delay-2 cursor-default">
      <span class="absolute top-6 right-6 bg-cyan-500/10 text-cyan-700 text-[11px] font-bold px-3 py-1 rounded-full tracking-wide">Terbaru</span>
      <div class="w-16 h-16 bg-gradient-to-br from-cyan-50 to-cyan-100 border border-cyan-200/50 rounded-2xl flex items-center justify-center text-3xl mb-7">✨</div>
      <h3 class="font-serif text-xl font-bold text-slate-900 mb-3">Bleaching Gigi</h3>
      <p class="text-slate-500 text-sm leading-relaxed mb-6">Teknologi pemutihan gigi terkini untuk hasil lebih cerah hingga 8 tingkat shade, aman dan tanpa efek samping.</p>
      <a href="register.php" class="inline-flex items-center gap-1.5 text-sm font-semibold text-cyan-600 hover:gap-3 transition-all">Booking sekarang <span>→</span></a>
    </div>

    <!-- Card 3 -->
    <div class="relative bg-white/65 backdrop-blur-xl border border-white/80 rounded-3xl p-10 overflow-hidden card-hover service-line reveal delay-3 cursor-default">
      <div class="w-16 h-16 bg-gradient-to-br from-cyan-50 to-cyan-100 border border-cyan-200/50 rounded-2xl flex items-center justify-center text-3xl mb-7">😁</div>
      <h3 class="font-serif text-xl font-bold text-slate-900 mb-3">Scaling Gigi</h3>
      <p class="text-slate-500 text-sm leading-relaxed mb-6">Pembersihan karang gigi secara profesional dengan teknik ultrasonic scaling untuk menjaga kesehatan gusi optimal.</p>
      <a href="register.php" class="inline-flex items-center gap-1.5 text-sm font-semibold text-cyan-600 hover:gap-3 transition-all">Booking sekarang <span>→</span></a>
    </div>

    <!-- Card 4 -->
    <div class="relative bg-white/65 backdrop-blur-xl border border-white/80 rounded-3xl p-10 overflow-hidden card-hover service-line reveal delay-1 cursor-default">
      <div class="w-16 h-16 bg-gradient-to-br from-cyan-50 to-cyan-100 border border-cyan-200/50 rounded-2xl flex items-center justify-center text-3xl mb-7">🔬</div>
      <h3 class="font-serif text-xl font-bold text-slate-900 mb-3">Ortodonti</h3>
      <p class="text-slate-500 text-sm leading-relaxed mb-6">Pemasangan behel metal, ceramic, maupun clear aligner untuk merapikan gigi dengan hasil presisi dan estetis.</p>
      <a href="register.php" class="inline-flex items-center gap-1.5 text-sm font-semibold text-cyan-600 hover:gap-3 transition-all">Booking sekarang <span>→</span></a>
    </div>

    <!-- Card 5 -->
    <div class="relative bg-white/65 backdrop-blur-xl border border-white/80 rounded-3xl p-10 overflow-hidden card-hover service-line reveal delay-2 cursor-default">
      <div class="w-16 h-16 bg-gradient-to-br from-cyan-50 to-cyan-100 border border-cyan-200/50 rounded-2xl flex items-center justify-center text-3xl mb-7">💎</div>
      <h3 class="font-serif text-xl font-bold text-slate-900 mb-3">Veneer Gigi</h3>
      <p class="text-slate-500 text-sm leading-relaxed mb-6">Lapisan porcelain tipis untuk mempercantik bentuk, warna, dan ukuran gigi sesuai keinginan estetika Anda.</p>
      <a href="register.php" class="inline-flex items-center gap-1.5 text-sm font-semibold text-cyan-600 hover:gap-3 transition-all">Booking sekarang <span>→</span></a>
    </div>

    <!-- Card 6 -->
    <div class="relative bg-white/65 backdrop-blur-xl border border-white/80 rounded-3xl p-10 overflow-hidden card-hover service-line reveal delay-3 cursor-default">
      <div class="w-16 h-16 bg-gradient-to-br from-cyan-50 to-cyan-100 border border-cyan-200/50 rounded-2xl flex items-center justify-center text-3xl mb-7">🏥</div>
      <h3 class="font-serif text-xl font-bold text-slate-900 mb-3">Implan Gigi</h3>
      <p class="text-slate-500 text-sm leading-relaxed mb-6">Solusi permanen pengganti gigi yang hilang dengan hasil natural seperti gigi asli, awet hingga seumur hidup.</p>
      <a href="register.php" class="inline-flex items-center gap-1.5 text-sm font-semibold text-cyan-600 hover:gap-3 transition-all">Booking sekarang <span>→</span></a>
    </div>

  </div>
</section>

<!-- ===== PROCESS ===== -->
<section id="proses" class="relative py-24 px-6 md:px-10 bg-slate-900 z-10 overflow-hidden">
  <!-- Blobs dark section -->
  <div class="absolute top-[-150px] left-[-150px] w-[500px] h-[500px] bg-cyan-500 rounded-full blur-[150px] opacity-[0.07] pointer-events-none"></div>
  <div class="absolute bottom-[-150px] right-[-100px] w-[400px] h-[400px] bg-violet-600 rounded-full blur-[130px] opacity-[0.08] pointer-events-none"></div>

  <div class="text-center mb-16 reveal">
    <span class="inline-block text-xs font-bold tracking-[3px] uppercase text-cyan-400 mb-3">Cara Kerja</span>
    <h2 class="font-serif text-5xl font-extrabold tracking-tight text-white mb-4">Booking dalam <span class="text-cyan-400">4 Langkah</span></h2>
    <p class="text-slate-400 text-base max-w-md mx-auto leading-relaxed">Proses mudah dan cepat tanpa perlu antre di klinik.</p>
  </div>

  <div class="max-w-7xl mx-auto relative">
    <!-- Connector line -->
    <div class="absolute top-[26px] left-[calc(12.5%+26px)] w-[calc(75%-52px)] h-px bg-gradient-to-r from-transparent via-cyan-500/40 to-transparent hidden md:block"></div>

    <div class="grid md:grid-cols-4 gap-6 relative z-10">
      <div class="bg-white/[0.04] border border-white/[0.08] hover:border-cyan-500/30 hover:bg-white/[0.07] rounded-3xl p-8 text-center transition-all duration-300 reveal delay-1">
        <div class="w-13 h-13 w-[52px] h-[52px] bg-gradient-to-br from-cyan-400 to-cyan-600 rounded-full flex items-center justify-center font-serif text-xl font-bold text-white mx-auto mb-5 ring-8 ring-cyan-500/10">1</div>
        <h4 class="font-serif text-lg font-bold text-white mb-2">Daftar Akun</h4>
        <p class="text-sm text-slate-500 leading-relaxed">Buat akun pasien dalam 2 menit dengan data dasar Anda.</p>
      </div>
      <div class="bg-white/[0.04] border border-white/[0.08] hover:border-cyan-500/30 hover:bg-white/[0.07] rounded-3xl p-8 text-center transition-all duration-300 reveal delay-2">
        <div class="w-[52px] h-[52px] bg-gradient-to-br from-cyan-400 to-cyan-600 rounded-full flex items-center justify-center font-serif text-xl font-bold text-white mx-auto mb-5 ring-8 ring-cyan-500/10">2</div>
        <h4 class="font-serif text-lg font-bold text-white mb-2">Pilih Layanan</h4>
        <p class="text-sm text-slate-500 leading-relaxed">Pilih jenis perawatan dan dokter spesialis yang sesuai kebutuhan Anda.</p>
      </div>
      <div class="bg-white/[0.04] border border-white/[0.08] hover:border-cyan-500/30 hover:bg-white/[0.07] rounded-3xl p-8 text-center transition-all duration-300 reveal delay-3">
        <div class="w-[52px] h-[52px] bg-gradient-to-br from-cyan-400 to-cyan-600 rounded-full flex items-center justify-center font-serif text-xl font-bold text-white mx-auto mb-5 ring-8 ring-cyan-500/10">3</div>
        <h4 class="font-serif text-lg font-bold text-white mb-2">Tentukan Jadwal</h4>
        <p class="text-sm text-slate-500 leading-relaxed">Pilih tanggal dan waktu yang tersedia sesuai jadwal kenyamanan Anda.</p>
      </div>
      <div class="bg-white/[0.04] border border-white/[0.08] hover:border-cyan-500/30 hover:bg-white/[0.07] rounded-3xl p-8 text-center transition-all duration-300 reveal delay-3">
        <div class="w-[52px] h-[52px] bg-gradient-to-br from-cyan-400 to-cyan-600 rounded-full flex items-center justify-center font-serif text-xl font-bold text-white mx-auto mb-5 ring-8 ring-cyan-500/10">4</div>
        <h4 class="font-serif text-lg font-bold text-white mb-2">Hadir & Selesai</h4>
        <p class="text-sm text-slate-500 leading-relaxed">Terima konfirmasi dan datang sesuai jadwal yang dipilih.</p>
      </div>
    </div>
  </div>
</section>

<!-- ===== ABOUT ===== -->
<section id="about" class="relative py-24 px-6 md:px-10 z-10">
  <div class="max-w-7xl mx-auto bg-white/65 backdrop-blur-xl border border-white/80 shadow-xl shadow-cyan-500/5 rounded-[40px] p-10 md:p-20 grid md:grid-cols-2 gap-16 items-center">

    <!-- Image -->
    <div class="relative reveal">
      <div class="w-full aspect-square bg-gradient-to-br from-cyan-1 to-cyan-50 rounded-3xl flex items-center justify-center relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_70%,rgba(6,182,212,0.2),transparent_60%)]"></div>
        <img src="assets/image/gigikita.png" class="w-3/4 relative drop-shadow-2xl" alt="DentalCare">
      </div>
      <!-- Stat badges -->
      <div class="absolute -bottom-4 -right-4 bg-white rounded-2xl px-5 py-3.5 shadow-xl border border-slate-100">
        <strong class="font-serif text-2xl text-cyan-600 block">98%</strong>
        <span class="text-xs text-slate-400 font-medium">Tingkat Kepuasan</span>
      </div>
      <div class="absolute -top-4 -left-4 bg-white rounded-2xl px-5 py-3.5 shadow-xl border border-slate-100">
        <strong class="font-serif text-2xl text-cyan-600 block">10+</strong>
        <span class="text-xs text-slate-400 font-medium">Tahun Pengalaman</span>
      </div>
    </div>

    <!-- Text -->
    <div class="reveal">
      <span class="inline-block text-xs font-bold tracking-[3px] uppercase text-cyan-600 mb-4">Tentang Kami</span>
      <h2 class="font-serif text-4xl md:text-5xl font-extrabold tracking-tight text-slate-900 mb-6 leading-tight">
        Kenapa Pilih <span class="text-cyan-500">DentalCare?</span>
      </h2>
      <p class="text-slate-500 text-base leading-relaxed mb-4">DentalCare hadir sebagai solusi booking dokter gigi online terpercaya dengan sistem manajemen jadwal realtime yang memudahkan pasien.</p>
      <p class="text-slate-500 text-base leading-relaxed mb-8">Desain premium, dashboard realtime, dan pelayanan profesional membuat pengalaman booking menjadi jauh lebih nyaman.</p>

      <ul class="space-y-3.5 mb-10">
        <li class="flex items-start gap-3 text-[15px] text-slate-700">
          <span class="w-5 h-5 rounded-full bg-cyan-500 flex items-center justify-center flex-shrink-0 mt-0.5">
            <svg class="w-2.5 h-2.5 text-white" viewBox="0 0 10 10" fill="none"><path d="M1.5 5L4 7.5L8.5 2.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          Dashboard pasien realtime & riwayat kunjungan lengkap
        </li>
        <li class="flex items-start gap-3 text-[15px] text-slate-700">
          <span class="w-5 h-5 rounded-full bg-cyan-500 flex items-center justify-center flex-shrink-0 mt-0.5">
            <svg class="w-2.5 h-2.5 text-white" viewBox="0 0 10 10" fill="none"><path d="M1.5 5L4 7.5L8.5 2.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          Dokter bersertifikat dan berpengalaman di bidangnya
        </li>
        <li class="flex items-start gap-3 text-[15px] text-slate-700">
          <span class="w-5 h-5 rounded-full bg-cyan-500 flex items-center justify-center flex-shrink-0 mt-0.5">
            <svg class="w-2.5 h-2.5 text-white" viewBox="0 0 10 10" fill="none"><path d="M1.5 5L4 7.5L8.5 2.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          Peralatan klinik modern berstandar internasional
        </li>
        <li class="flex items-start gap-3 text-[15px] text-slate-700">
          <span class="w-5 h-5 rounded-full bg-cyan-500 flex items-center justify-center flex-shrink-0 mt-0.5">
            <svg class="w-2.5 h-2.5 text-white" viewBox="0 0 10 10" fill="none"><path d="M1.5 5L4 7.5L8.5 2.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          Konsultasi awal gratis untuk pasien baru
        </li>
      </ul>

      <a href="register.php" class="inline-block bg-cyan-500 hover:bg-cyan-600 text-white px-9 py-4 rounded-full font-semibold transition shadow-xl shadow-cyan-500/35 hover:-translate-y-0.5">Daftar Sekarang — Gratis</a>
    </div>
  </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section id="testimoni" class="relative py-24 px-6 md:px-10 z-10">
  <div class="text-center mb-16 reveal">
    <span class="inline-block text-xs font-bold tracking-[3px] uppercase text-cyan-600 mb-3">Testimoni</span>
    <h2 class="font-serif text-5xl font-extrabold tracking-tight text-slate-900 mb-4">Kata <span class="text-cyan-500">Pasien Kami</span></h2>
    <p class="text-slate-500 text-base max-w-md mx-auto">Kepercayaan pasien adalah prioritas utama kami.</p>
  </div>

  <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-6">

    <div class="bg-white/65 backdrop-blur-xl border border-white/80 rounded-3xl p-9 hover:-translate-y-2 hover:shadow-lg hover:shadow-cyan-500/10 transition-all duration-300 reveal delay-1">
      <div class="text-amber-400 text-base tracking-widest mb-4">★★★★★</div>
      <p class="text-slate-600 text-sm leading-relaxed mb-6 italic">
        <span class="font-serif text-4xl text-cyan-200 leading-none mr-1 align-[-12px]">"</span>Pelayanannya sangat profesional dan ramah. Proses booking online sangat mudah, tidak perlu antre lama. Sangat direkomendasikan!
      </p>
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-cyan-300 to-cyan-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">AS</div>
        <div>
          <div class="font-semibold text-sm text-slate-800">Anisa Sari</div>
          <div class="text-xs text-slate-400 mt-0.5">Pasien Bleaching, Jakarta</div>
        </div>
      </div>
    </div>

    <div class="bg-white/65 backdrop-blur-xl border border-white/80 rounded-3xl p-9 hover:-translate-y-2 hover:shadow-lg hover:shadow-cyan-500/10 transition-all duration-300 reveal delay-2">
      <div class="text-amber-400 text-base tracking-widest mb-4">★★★★★</div>
      <p class="text-slate-600 text-sm leading-relaxed mb-6 italic">
        <span class="font-serif text-4xl text-cyan-200 leading-none mr-1 align-[-12px]">"</span>Dokternya sangat teliti dan menjelaskan prosedur dengan detail. Hasilnya melebihi ekspektasi saya. Klinik terbaik yang pernah dikunjungi.
      </p>
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-violet-300 to-violet-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">BR</div>
        <div>
          <div class="font-semibold text-sm text-slate-800">Budi Raharjo</div>
          <div class="text-xs text-slate-400 mt-0.5">Pasien Orthodonti, Bandung</div>
        </div>
      </div>
    </div>

    <div class="bg-white/65 backdrop-blur-xl border border-white/80 rounded-3xl p-9 hover:-translate-y-2 hover:shadow-lg hover:shadow-cyan-500/10 transition-all duration-300 reveal delay-3">
      <div class="text-amber-400 text-base tracking-widest mb-4">★★★★★</div>
      <p class="text-slate-600 text-sm leading-relaxed mb-6 italic">
        <span class="font-serif text-4xl text-cyan-200 leading-none mr-1 align-[-12px]">"</span>Sistem booking online DentalCare sangat canggih. Reminder otomatisnya membantu sekali agar tidak lupa jadwal perawatan.
      </p>
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-emerald-300 to-emerald-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">DK</div>
        <div>
          <div class="font-semibold text-sm text-slate-800">Dewi Kusuma</div>
          <div class="text-xs text-slate-400 mt-0.5">Pasien Veneer, Surabaya</div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ===== CTA ===== -->
<section class="relative py-24 px-6 md:px-10 z-10">
  <div class="max-w-4xl mx-auto bg-slate-900 rounded-[40px] p-16 md:p-20 text-center relative overflow-hidden reveal">
    <div class="absolute top-[-80px] left-[-80px] w-[350px] h-[350px] bg-cyan-500 rounded-full blur-[120px] opacity-[0.12] pointer-events-none"></div>
    <div class="absolute bottom-[-80px] right-[-60px] w-[300px] h-[300px] bg-violet-600 rounded-full blur-[100px] opacity-[0.1] pointer-events-none"></div>

    <h2 class="font-serif text-5xl font-extrabold text-white tracking-tight mb-5 relative z-10">
      Mulai Perjalanan<br><span class="text-cyan-400">Senyum Sehat</span> Anda
    </h2>
    <p class="text-slate-400 text-base mb-10 relative z-10">Bergabunglah dengan 5,000+ pasien yang sudah mempercayakan perawatan gigi mereka kepada DentalCare.</p>
    <div class="flex justify-center gap-4 flex-wrap relative z-10">
      <a href="register.php" class="bg-white hover:bg-cyan-50 text-slate-900 px-10 py-4 rounded-full font-bold text-base transition shadow-2xl hover:-translate-y-0.5">Daftar Gratis Sekarang</a>
      <a href="login.php" class="border border-white/20 hover:border-white/60 text-white/70 hover:text-white px-9 py-4 rounded-full font-semibold text-base transition hover:bg-white/5">Sudah Punya Akun</a>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="bg-slate-900 px-6 md:px-10 pt-16 pb-10 relative z-10">
  <div class="max-w-7xl mx-auto">
    <div class="grid md:grid-cols-4 gap-12 pb-12 border-b border-white/[0.07] mb-10">
      <div>
        <a href="#home" class="font-serif text-2xl font-extrabold text-cyan-400 flex items-center gap-1 mb-4">
          DentalCare<span class="w-2 h-2 rounded-full bg-cyan-400 mb-3 inline-block"></span>
        </a>
        <p class="text-sm text-white/35 leading-relaxed max-w-[260px]">Klinik gigi modern dengan sistem booking online terpercaya untuk pengalaman perawatan yang lebih nyaman.</p>
      </div>
      <div>
        <h5 class="text-xs font-bold tracking-[1.5px] uppercase text-white/50 mb-5">Layanan</h5>
        <ul class="space-y-2.5">
          <li><a href="#" class="text-sm text-white/35 hover:text-cyan-400 transition">Pemeriksaan Gigi</a></li>
          <li><a href="#" class="text-sm text-white/35 hover:text-cyan-400 transition">Bleaching</a></li>
          <li><a href="#" class="text-sm text-white/35 hover:text-cyan-400 transition">Scaling</a></li>
          <li><a href="#" class="text-sm text-white/35 hover:text-cyan-400 transition">Ortodonti</a></li>
          <li><a href="#" class="text-sm text-white/35 hover:text-cyan-400 transition">Veneer & Implan</a></li>
        </ul>
      </div>
      <div>
        <h5 class="text-xs font-bold tracking-[1.5px] uppercase text-white/50 mb-5">Klinik</h5>
        <ul class="space-y-2.5">
          <li><a href="#about" class="text-sm text-white/35 hover:text-cyan-400 transition">Tentang Kami</a></li>
          <li><a href="#" class="text-sm text-white/35 hover:text-cyan-400 transition">Tim Dokter</a></li>
          <li><a href="#" class="text-sm text-white/35 hover:text-cyan-400 transition">Fasilitas</a></li>
          <li><a href="#" class="text-sm text-white/35 hover:text-cyan-400 transition">Blog Kesehatan</a></li>
        </ul>
      </div>
      <div>
        <h5 class="text-xs font-bold tracking-[1.5px] uppercase text-white/50 mb-5">Kontak</h5>
        <ul class="space-y-2.5">
          <li><span class="text-sm text-white/35 hover:text-cyan-400 transition">📍 Jombang</span></li>
          <li class="text-sm text-white/35 hover:text-cyan-400 transition">📞 (021) 8888-9999</li>
          <li class="text-sm text-white/35 hover:text-cyan-400 transition">✉️ hello@dentalcare.id</li>
        </ul>
      </div>
    </div>
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
      <p class="text-xs text-white/25">© 2026 DentalCare. Semua hak dilindungi undang-undang.</p>
      <span class="bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 text-xs font-semibold px-4 py-1.5 rounded-full">Made with ❤️ in Indonesia</span>
    </div>
  </div>
</footer>

<script>
  // Scroll reveal
  const reveals = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); }
    });
  }, { threshold: 0.1 });
  reveals.forEach(el => observer.observe(el));

  // Navbar shrink on scroll
  const nav = document.getElementById('nav-inner');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 60) {
      nav.style.background = 'rgba(255,255,255,0.92)';
      nav.style.padding = '10px 28px';
    } else {
      nav.style.background = 'rgba(255,255,255,0.7)';
      nav.style.padding = '';
    }
  });
</script>

</body>
</html>
