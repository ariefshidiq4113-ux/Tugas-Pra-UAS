<?php
// results.php - Pengumuman Hasil Seleksi
session_start();
require_once 'config.php';
requireStudentLogin();

$applicant = getApplicant($conn, $_SESSION['student_id']);
$status    = $applicant['status'] ?? 'registered';

if (!in_array($status, ['accepted','rejected','enrolled','ospek_registered','completed'])) {
    header('Location: /admissions/dashboard.php');
    exit;
}

$active_nav = 'results';
$page_title = 'Pengumuman Hasil';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengumuman | PMB Universitas Nusantara</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>tailwind.config={theme:{extend:{colors:{navy:{DEFAULT:'#1a3668',800:'#1a3668',900:'#12254a'},gold:{DEFAULT:'#c9922a',500:'#d4a843',600:'#c9922a'}},fontFamily:{display:['Playfair Display','serif']}}}}</script>
<style>
body{font-family:'Poppins',sans-serif;}
.nav-link{display:flex;align-items:center;gap:.75rem;padding:.625rem 1rem;border-radius:.5rem;font-size:.875rem;font-weight:500;transition:all .2s;color:rgba(255,255,255,.7);}
.nav-link:hover{background:rgba(255,255,255,.1);color:white;}
.nav-link.active{background:#c9922a;color:#1a3668;font-weight:600;}
.card{background:white;border-radius:1rem;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #f3f4f6;}
@keyframes confetti-fall { to { transform: translateY(100vh) rotate(720deg); opacity: 0; } }
.confetti { position: fixed; top: -10px; animation: confetti-fall 3s ease-in forwards; pointer-events: none; z-index: 100; }
</style>
</head>
<body class="bg-gray-50">
<div class="flex min-h-screen">
<?php include 'includes/nav.php'; ?>

<div class="flex-1 ml-64">
    <header class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-20">
        <h1 class="text-xl font-bold text-navy-800">Pengumuman Hasil Seleksi</h1>
        <p class="text-sm text-gray-400">Tahun Akademik 2026/2027</p>
    </header>

    <main class="p-8">
        <?php if ($status === 'accepted' || in_array($status, ['enrolled','ospek_registered','completed'])): ?>
        <!-- ACCEPTED -->
        <div class="max-w-2xl mx-auto">
            <!-- Confetti Script -->
            <script>
            window.onload = function() {
                const colors = ['#1a3668','#c9922a','#3b82f6','#10b981','#f59e0b'];
                for (let i = 0; i < 60; i++) {
                    const el = document.createElement('div');
                    el.className = 'confetti';
                    el.style.cssText = `left:${Math.random()*100}%;width:${6+Math.random()*8}px;height:${6+Math.random()*8}px;background:${colors[Math.floor(Math.random()*colors.length)]};border-radius:${Math.random()>.5?'50%':'2px'};animation-delay:${Math.random()*2}s;animation-duration:${2+Math.random()*2}s;opacity:.9;`;
                    document.body.appendChild(el);
                }
            };
            </script>

            <!-- Accepted Card -->
            <div class="card overflow-hidden mb-6">
                <div class="bg-gradient-to-r from-green-600 to-emerald-600 text-white text-center py-14 px-8 relative">
                    <div class="text-7xl mb-4">🎉</div>
                    <h2 style="font-family:'Playfair Display',serif" class="text-4xl font-bold mb-2">Selamat!</h2>
                    <p class="text-white/80 text-lg">Anda dinyatakan <strong>DITERIMA</strong></p>
                </div>
                <div class="p-8">
                    <div class="text-center mb-6">
                        <div class="text-xs text-gray-400 uppercase tracking-wider mb-1">Program Studi yang Diterima</div>
                        <div class="text-2xl font-bold text-navy-800"><?= htmlspecialchars($applicant['accepted_major'] ?? $applicant['major_choice_1']) ?></div>
                        <div class="text-sm text-gray-400 mt-1">Universitas Nusantara · Tahun Akademik 2026/2027</div>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-5 mb-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <div class="text-xs text-gray-400 mb-0.5">Nama Lengkap</div>
                                <div class="font-semibold text-sm text-gray-800"><?= htmlspecialchars($_SESSION['student_name']) ?></div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400 mb-0.5">No. Pendaftaran</div>
                                <div class="font-semibold text-sm text-gray-800"><?= htmlspecialchars($applicant['registration_number']) ?></div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400 mb-0.5">Tanggal Pengumuman</div>
                                <div class="font-semibold text-sm text-gray-800"><?= formatDate($applicant['updated_at']) ?></div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400 mb-0.5">Status</div>
                                <div><?= getStatusBadge($status) ?></div>
                            </div>
                        </div>
                    </div>

                    <?php if ($applicant['review_notes']): ?>
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-5 text-sm text-blue-800">
                        <strong>Catatan dari Tim Seleksi:</strong><br>
                        <?= htmlspecialchars($applicant['review_notes']) ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($status === 'accepted'): ?>
                    <!-- Next Step: Daftar Ulang -->
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-5">
                        <h3 class="font-bold text-amber-800 mb-2">⚠️ Langkah Selanjutnya</h3>
                        <p class="text-sm text-amber-700 mb-3">Segera lakukan daftar ulang dan pembayaran UKT sebelum batas waktu yang ditentukan. Keterlambatan dapat menyebabkan pembatalan kelulusan.</p>
                        <div class="text-sm text-amber-700"><strong>Batas daftar ulang:</strong> 30 hari setelah pengumuman</div>
                    </div>
                    <a href="/admissions/reenrollment.php" class="block w-full bg-navy-800 hover:bg-navy-900 text-white text-center font-bold py-4 rounded-xl transition text-lg">
                        💳 Lakukan Daftar Ulang Sekarang →
                    </a>
                    <?php else: ?>
                    <div class="text-center text-sm text-gray-400">
                        ✅ Anda sudah melakukan daftar ulang. 
                        <?= in_array($status,['ospek_registered','completed']) ? '<a href="/admissions/ospek.php" class="text-navy-800 font-semibold hover:underline">Lihat info OSPEK →</a>' : '' ?>
                    </div>
                    <?php endif; ?>

                    <!-- Print Button -->
                    <button onclick="window.print()" class="mt-4 w-full border-2 border-gray-200 text-gray-500 font-medium py-3 rounded-xl hover:bg-gray-50 transition text-sm">
                        🖨️ Cetak Surat Kelulusan
                    </button>
                </div>
            </div>

            <!-- Info Card -->
            <div class="card p-6">
                <h3 class="font-bold text-navy-800 mb-4">Informasi Penting</h3>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex gap-3"><span>📅</span><div><strong>Daftar Ulang:</strong> 1-30 Juni 2026 (dapat berubah)</div></div>
                    <div class="flex gap-3"><span>💰</span><div><strong>Biaya UKT:</strong> Disesuaikan dengan program studi dan jalur masuk</div></div>
                    <div class="flex gap-3"><span>📧</span><div><strong>Konfirmasi:</strong> Email konfirmasi akan dikirim ke <?= htmlspecialchars($_SESSION['student_email']) ?></div></div>
                    <div class="flex gap-3"><span>📞</span><div><strong>Bantuan:</strong> Hubungi PMB: (0231) 123-456 atau pmb@universitas.ac.id</div></div>
                </div>
            </div>
        </div>

        <?php else: ?>
        <!-- REJECTED -->
        <div class="max-w-2xl mx-auto">
            <div class="card overflow-hidden mb-6">
                <div class="bg-gradient-to-r from-gray-600 to-gray-700 text-white text-center py-14 px-8">
                    <div class="text-7xl mb-4">😔</div>
                    <h2 style="font-family:'Playfair Display',serif" class="text-3xl font-bold mb-2">Mohon Maaf</h2>
                    <p class="text-white/80">Anda dinyatakan <strong>belum dapat diterima</strong> pada seleksi ini.</p>
                </div>
                <div class="p-8">
                    <div class="bg-gray-50 rounded-2xl p-5 mb-5">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <div class="text-xs text-gray-400 mb-0.5">Nama Lengkap</div>
                                <div class="font-semibold text-sm"><?= htmlspecialchars($_SESSION['student_name']) ?></div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400 mb-0.5">No. Pendaftaran</div>
                                <div class="font-semibold text-sm"><?= htmlspecialchars($applicant['registration_number']) ?></div>
                            </div>
                        </div>
                    </div>

                    <?php if ($applicant['review_notes']): ?>
                    <div class="bg-red-50 border border-red-100 rounded-xl p-4 mb-5 text-sm text-red-800">
                        <strong>Alasan / Catatan:</strong><br><?= htmlspecialchars($applicant['review_notes']) ?>
                    </div>
                    <?php endif; ?>

                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 text-sm text-blue-800">
                        <h4 class="font-bold mb-2">💪 Jangan Menyerah!</h4>
                        <p class="mb-3">Anda dapat mendaftar kembali pada gelombang selanjutnya atau mempertimbangkan program studi lain yang sesuai dengan potensi Anda.</p>
                        <p>Hubungi tim konseling kami untuk informasi lebih lanjut.</p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>
</div>
</div>
</body>
</html>