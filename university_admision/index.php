<?php
// index.php - Landing Page
session_start();
require_once 'config.php';
require_once 'help.php';

$page_title = 'Selamat Datang';

// Hitung statistik
$total_res = $conn->query("SELECT COUNT(*) as c FROM applicants")->fetch_assoc()['c'] ?? 0;
$total_acc = $conn->query("SELECT COUNT(*) as c FROM applicants WHERE status IN ('accepted','enrolled','ospek_registered','completed')")->fetch_assoc()['c'] ?? 0;
$total_enr = $conn->query("SELECT COUNT(*) as c FROM applicants WHERE status IN ('enrolled','ospek_registered','completed')")->fetch_assoc()['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Universitas Nusantara | PMB 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
    tailwind.config = {
        theme: { extend: {
            colors: {
                navy: { DEFAULT:'#1a3668', 50:'#eef2f9', 800:'#1a3668', 900:'#12254a' },
                gold: { DEFAULT:'#c9922a', 400:'#e6b85c', 500:'#d4a843', 600:'#c9922a' },
            },
            fontFamily: { display:['Playfair Display','serif'], body:['Poppins','sans-serif'] }
        }}
    }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .hero-bg { background: linear-gradient(135deg, #0f1e3d 0%, #1a3668 50%, #1e4a8a 100%); }
        .hero-pattern { background-image: radial-gradient(circle at 20% 50%, rgba(201,146,42,0.15) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(255,255,255,0.05) 0%, transparent 40%); }
        .step-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(26,54,104,0.15); }
        .step-card { transition: all 0.3s ease; }
        .floating { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
        .counter { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gray-50">

<!-- Top Bar -->
<div class="bg-navy-900 text-white/60 text-xs py-2 px-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <span>📞 (0231) 123-456 &nbsp;|&nbsp; 📧 pmb@universitas.ac.id</span>
        <span>Penerimaan Mahasiswa Baru Tahun Akademik 2026/2027</span>
    </div>
</div>

<!-- Navbar -->
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-navy-800 flex items-center justify-center text-white font-bold text-xl">U</div>
                <div>
                    <div style="font-family:'Playfair Display',serif" class="font-bold text-navy-800 leading-tight">Universitas Nusantara</div>
                    <div class="text-[10px] text-gray-400 uppercase tracking-wider">Cirebon, Jawa Barat</div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <?php if (isStudentLoggedIn()): ?>
                    <a href="/university_admision/admissions/dashboard.php" class="bg-navy-800 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-navy-900 transition">Dashboard</a>
                    <a href="/university_admision/admissions/logout.php" class="text-gray-500 hover:text-gray-700 text-sm">Keluar</a>
                <?php else: ?>
                    <a href="/university_admision/admissions/login.php" class="text-navy-800 font-medium text-sm hover:text-gold-600">Masuk</a>
                    <a href="/university_admision/admissions/register.php" class="bg-navy-800 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-navy-900 transition shadow">Daftar Sekarang</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-bg hero-pattern text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <div class="inline-flex items-center gap-2 bg-gold/20 border border-gold/30 rounded-full px-4 py-1.5 text-sm text-gold-400 mb-6">
                    <span class="w-2 h-2 bg-gold-400 rounded-full animate-pulse"></span>
                    Pendaftaran Dibuka · Tahun Akademik 2026/2027
                </div>
                <h1 style="font-family:'Playfair Display',serif" class="text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    Wujudkan Impianmu <span class="text-gold-400">Bersama Kami</span>
                </h1>
                <p class="text-white/70 text-lg leading-relaxed mb-8 max-w-lg">
                    Bergabunglah dengan ribuan mahasiswa berprestasi di Universitas Nusantara. Proses pendaftaran 100% online, cepat, dan mudah.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/university_admision/admissions/register.php" class="bg-gold text-navy-800 font-bold px-8 py-3.5 rounded-xl text-center hover:bg-gold-400 transition shadow-lg hover:shadow-xl">
                        🎓 Daftar Sekarang
                    </a>
                    <a href="#alur" class="border border-white/30 text-white font-semibold px-8 py-3.5 rounded-xl text-center hover:bg-white/10 transition">
                        Lihat Alur Pendaftaran
                    </a>
                </div>
            </div>
            <div class="hidden lg:block text-center">
                <!-- Stats Cards -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6 text-center">
                        <div class="counter text-4xl font-bold text-gold-400"><?= number_format($total_res) ?></div>
                        <div class="text-sm text-white/60 mt-1">Pendaftar</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6 text-center">
                        <div class="counter text-4xl font-bold text-gold-400"><?= number_format($total_acc) ?></div>
                        <div class="text-sm text-white/60 mt-1">Diterima</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6 text-center">
                        <div class="counter text-4xl font-bold text-gold-400"><?= number_format($total_enr) ?></div>
                        <div class="text-sm text-white/60 mt-1">Terdaftar</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6 text-center">
                        <div class="counter text-4xl font-bold text-gold-400">25+</div>
                        <div class="text-sm text-white/60 mt-1">Program Studi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Decorative wave -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,60 C360,0 1080,60 1440,20 L1440,60 Z" fill="#f9fafb"/>
        </svg>
    </div>
</section>

<!-- Alur Pendaftaran -->
<section id="alur" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="text-gold-600 font-semibold text-sm uppercase tracking-wider mb-2">Panduan</div>
            <h2 style="font-family:'Playfair Display',serif" class="text-4xl font-bold text-navy-800 mb-3">Alur Penerimaan Mahasiswa Baru</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Ikuti langkah-langkah berikut untuk menyelesaikan proses pendaftaran Anda.</p>
        </div>

        <!-- Steps Flow -->
        <div class="relative">
            <!-- Desktop: Horizontal arrows -->
            <div class="hidden lg:flex items-start justify-between gap-4 relative">
                <!-- Arrow line -->
                <div class="absolute top-12 left-[10%] right-[10%] h-0.5 bg-gradient-to-r from-navy-800 to-gold-500 z-0"></div>

                <?php
                $steps = [
                    ['num'=>1, 'icon'=>'💻', 'title'=>'Pendaftaran Online', 'subtitle'=>'Registrasi & Isi Data', 'desc'=>'Buat akun, isi formulir pendaftaran dengan data diri dan pilihan program studi.', 'color'=>'navy'],
                    ['num'=>2, 'icon'=>'📋', 'title'=>'Seleksi Berkas',     'subtitle'=>'Review Dokumen',       'desc'=>'Upload dokumen persyaratan. Tim kami akan memverifikasi kelengkapan dan kebenaran dokumen.', 'color'=>'navy'],
                    ['num'=>3, 'icon'=>'📣', 'title'=>'Pengumuman Hasil',   'subtitle'=>'Keputusan Seleksi',    'desc'=>'Hasil seleksi diumumkan melalui portal. Notifikasi dikirim ke email terdaftar.', 'color'=>'gold'],
                    ['num'=>4, 'icon'=>'💳', 'title'=>'Daftar Ulang',       'subtitle'=>'Registrasi & Bayar',   'desc'=>'Lakukan daftar ulang dan pembayaran UKT/SPP sesuai jadwal yang ditentukan.', 'color'=>'gold'],
                    ['num'=>5, 'icon'=>'🎓', 'title'=>'OSPEK',              'subtitle'=>'Orientasi Kampus',     'desc'=>'Pengenalan kehidupan kampus, program studi, dan komunitas mahasiswa baru.', 'color'=>'green'],
                ];
                foreach ($steps as $s):
                    $colors = [
                        'navy'  => 'bg-navy-800 text-white',
                        'gold'  => 'bg-gold text-white',
                        'green' => 'bg-emerald-600 text-white',
                    ];
                    $border = ['navy'=>'border-navy-800','gold'=>'border-gold-500','green'=>'border-emerald-600'];
                ?>
                <div class="step-card flex flex-col items-center text-center w-1/5 relative z-10">
                    <div class="w-24 h-24 rounded-2xl <?= $colors[$s['color']] ?> flex flex-col items-center justify-center shadow-lg mb-4">
                        <span class="text-3xl"><?= $s['icon'] ?></span>
                        <span class="text-xs font-bold mt-1">Step <?= $s['num'] ?></span>
                    </div>
                    <h3 class="font-bold text-navy-800 text-sm mb-1"><?= $s['title'] ?></h3>
                    <p class="text-gold-600 text-xs font-medium mb-2"><?= $s['subtitle'] ?></p>
                    <p class="text-gray-500 text-xs leading-relaxed"><?= $s['desc'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Mobile: Vertical -->
            <div class="lg:hidden space-y-4">
                <?php foreach ($steps as $s):
                    $colors = ['navy'=>'bg-navy-800','gold'=>'bg-gold-600','green'=>'bg-emerald-600'];
                ?>
                <div class="flex gap-4 step-card bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <div class="w-14 h-14 rounded-xl <?= $colors[$s['color']] ?> text-white flex flex-col items-center justify-center flex-shrink-0 shadow">
                        <span class="text-2xl"><?= $s['icon'] ?></span>
                    </div>
                    <div>
                        <div class="text-xs text-gold-600 font-semibold mb-0.5">Step <?= $s['num'] ?></div>
                        <div class="font-bold text-navy-800 text-sm"><?= $s['title'] ?></div>
                        <p class="text-gray-500 text-xs mt-1 leading-relaxed"><?= $s['desc'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Program Studi Highlights -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <div class="text-gold-600 font-semibold text-sm uppercase tracking-wider mb-2">Program Studi</div>
            <h2 style="font-family:'Playfair Display',serif" class="text-4xl font-bold text-navy-800">Pilih Jurusan Terbaik</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $programs = [
                ['name'=>'Teknik Informatika',      'icon'=>'💻', 'quota'=>'120 kursi', 'bg'=>'from-blue-50 to-indigo-50'],
                ['name'=>'Manajemen Bisnis',         'icon'=>'📊', 'quota'=>'100 kursi', 'bg'=>'from-amber-50 to-yellow-50'],
                ['name'=>'Hukum',                   'icon'=>'⚖️', 'quota'=>'80 kursi',  'bg'=>'from-gray-50 to-slate-50'],
                ['name'=>'Kedokteran',               'icon'=>'🏥', 'quota'=>'60 kursi',  'bg'=>'from-green-50 to-emerald-50'],
                ['name'=>'Teknik Sipil',             'icon'=>'🏗️', 'quota'=>'90 kursi',  'bg'=>'from-orange-50 to-amber-50'],
                ['name'=>'Psikologi',                'icon'=>'🧠', 'quota'=>'80 kursi',  'bg'=>'from-pink-50 to-rose-50'],
                ['name'=>'Akuntansi',                'icon'=>'📈', 'quota'=>'100 kursi', 'bg'=>'from-teal-50 to-cyan-50'],
                ['name'=>'Pendidikan Bahasa Inggris','icon'=>'🌍', 'quota'=>'70 kursi',  'bg'=>'from-violet-50 to-purple-50'],
            ];
            foreach ($programs as $p):
            ?>
            <div class="step-card bg-gradient-to-br <?= $p['bg'] ?> border border-gray-100 rounded-2xl p-6 text-center">
                <div class="text-4xl mb-3"><?= $p['icon'] ?></div>
                <div class="font-bold text-navy-800 text-sm mb-1"><?= $p['name'] ?></div>
                <div class="text-xs text-gray-400"><?= $p['quota'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-gradient-to-r from-navy-800 to-navy-900 text-white">
    <div class="max-w-3xl mx-auto text-center px-4">
        <h2 style="font-family:'Playfair Display',serif" class="text-4xl font-bold mb-4">Siap Memulai Perjalananmu?</h2>
        <p class="text-white/70 text-lg mb-8">Daftarkan dirimu sekarang dan jadilah bagian dari keluarga besar Universitas Nusantara.</p>
        <div class="flex justify-center gap-4">
            <a href="/admissions/register.php" class="bg-gold text-navy-800 font-bold px-10 py-4 rounded-xl hover:bg-gold-400 transition shadow-xl text-lg">
                Daftar Sekarang →
            </a>
            <a href="/admissions/login.php" class="border-2 border-white/30 text-white font-semibold px-8 py-4 rounded-xl hover:bg-white/10 transition">
                Sudah Punya Akun
            </a>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>