<?php
// dashboard.php - Dashboard Mahasiswa
session_start();
require_once '../config.php';
requireStudentLogin();

$student_id = $_SESSION['student_id'];

// Ambil data applicant
$applicant = getApplicant($conn, $student_id);

// Ambil dokumen yang sudah diupload
$docs = [];
if ($applicant) {
    $stmt = $conn->prepare("SELECT * FROM documents WHERE applicant_id = ?");
    $stmt->bind_param("i", $applicant['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $docs[$row['doc_type']] = $row;
}

// Dokumen yang diperlukan
$required_docs = ['ktp', 'ijazah', 'transkrip', 'foto', 'surat_lulus'];
$docs_done = count($docs);
$docs_total = count($required_docs);

$status = $applicant['status'] ?? 'registered';
$step   = getStepNumber($status);

$page_title = 'Dashboard';
$active_nav = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | PMB Universitas Nusantara</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script>tailwind.config={theme:{extend:{colors:{navy:{DEFAULT:'#1a3668',50:'#eef2f9',800:'#1a3668',900:'#12254a'},gold:{DEFAULT:'#c9922a',400:'#e6b85c',500:'#d4a843',600:'#c9922a'}},fontFamily:{display:['Playfair Display','serif'],body:['Poppins','sans-serif']}}}}</script>
<style>
body{font-family:'Poppins',sans-serif;}
.card{background:white;border-radius:1rem;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #f3f4f6;}
.nav-link{display:flex;align-items:center;gap:.75rem;padding:.625rem 1rem;border-radius:.5rem;font-size:.875rem;font-weight:500;transition:all .2s;color:rgba(255,255,255,.7);}
.nav-link:hover{background:rgba(255,255,255,.1);color:white;}
.nav-link.active{background:#c9922a;color:#1a3668;font-weight:600;}
</style>
</head>
<body class="bg-gray-50">
<div class="flex min-h-screen">
<?php include 'includes/nav.php'; ?>

<!-- Main Content -->
<div class="flex-1 ml-64">
    <!-- Top Header -->
    <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between sticky top-0 z-20">
        <div>
            <h1 class="text-xl font-bold text-navy-800">Dashboard Pendaftaran</h1>
            <p class="text-sm text-gray-400">Selamat datang, <?= htmlspecialchars($_SESSION['student_name']) ?></p>
        </div>
        <div class="flex items-center gap-3">
            <?= getStatusBadge($status) ?>
            <span class="text-xs text-gray-400"><?= htmlspecialchars($applicant['registration_number'] ?? '-') ?></span>
        </div>
    </header>

    <main class="p-8">
        <?= showFlash() ?>

        <!-- Status Banner -->
        <?php if ($status === 'accepted'): ?>
        <div class="bg-green-600 text-white rounded-2xl p-5 mb-6 flex items-center gap-4">
            <div class="text-4xl">🎉</div>
            <div>
                <div class="font-bold text-lg">Selamat! Anda Diterima!</div>
                <div class="text-white/80 text-sm">Anda diterima di program studi <strong><?= htmlspecialchars($applicant['accepted_major'] ?? $applicant['major_choice_1']) ?></strong>. Segera lakukan daftar ulang.</div>
            </div>
            <a href="/admissions/reenrollment.php" class="ml-auto bg-white text-green-700 font-bold px-5 py-2.5 rounded-xl text-sm whitespace-nowrap hover:bg-green-50 transition">Daftar Ulang →</a>
        </div>
        <?php elseif ($status === 'rejected'): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-5 mb-6">
            <div class="font-bold mb-1">Hasil Seleksi</div>
            <div class="text-sm">Mohon maaf, Anda belum berhasil dalam seleksi berkas. <?= $applicant['review_notes'] ? '<br>Catatan: ' . htmlspecialchars($applicant['review_notes']) : '' ?></div>
        </div>
        <?php elseif ($status === 'under_review'): ?>
        <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-5 mb-6 flex items-center gap-3">
            <div class="text-3xl">⏳</div>
            <div>
                <div class="font-bold">Dokumen Sedang Diverifikasi</div>
                <div class="text-sm">Tim seleksi sedang memeriksa dokumen Anda. Kami akan mengirimkan notifikasi via email.</div>
            </div>
        </div>
        <?php elseif ($status === 'enrolled'): ?>
        <div class="bg-teal-600 text-white rounded-2xl p-5 mb-6 flex items-center gap-4">
            <div class="text-4xl">✅</div>
            <div>
                <div class="font-bold text-lg">Daftar Ulang Berhasil!</div>
                <div class="text-white/80 text-sm">Pembayaran UKT Anda telah terverifikasi. Silakan daftar OSPEK.</div>
            </div>
            <a href="/admissions/ospek.php" class="ml-auto bg-white text-teal-700 font-bold px-5 py-2.5 rounded-xl text-sm whitespace-nowrap hover:bg-teal-50 transition">Daftar OSPEK →</a>
        </div>
        <?php elseif ($status === 'ospek_registered'): ?>
        <div class="bg-indigo-600 text-white rounded-2xl p-5 mb-6 flex items-center gap-4">
            <div class="text-4xl">🎓</div>
            <div>
                <div class="font-bold text-lg">Terdaftar OSPEK!</div>
                <div class="text-white/80 text-sm">Anda sudah terdaftar untuk OSPEK. Periksa jadwal dan informasi selengkapnya.</div>
            </div>
            <a href="/admissions/ospek.php" class="ml-auto bg-white text-indigo-700 font-bold px-5 py-2.5 rounded-xl text-sm whitespace-nowrap hover:bg-indigo-50 transition">Lihat Detail →</a>
        </div>
        <?php endif; ?>

        <!-- Progress Steps -->
        <div class="card p-6 mb-6">
            <h2 class="font-bold text-navy-800 mb-5">Progress Pendaftaran Anda</h2>
            <div class="flex items-center justify-between relative">
                <div class="absolute top-5 left-10 right-10 h-0.5 bg-gray-200 z-0"></div>
                <?php
                $steps_flow = [
                    ['label'=>'Pendaftaran',   'sublabel'=>'Registrasi Akun', 'icon'=>'💻', 'step'=>1],
                    ['label'=>'Upload Dokumen','sublabel'=>'Seleksi Berkas',  'icon'=>'📄', 'step'=>2],
                    ['label'=>'Pengumuman',    'sublabel'=>'Hasil Seleksi',   'icon'=>'📣', 'step'=>3],
                    ['label'=>'Daftar Ulang',  'sublabel'=>'Bayar UKT',       'icon'=>'💳', 'step'=>4],
                    ['label'=>'OSPEK',         'sublabel'=>'Orientasi',       'icon'=>'🎓', 'step'=>5],
                ];
                foreach ($steps_flow as $sf):
                    $is_done   = $step > $sf['step'];
                    $is_active = $step === $sf['step'];
                    // Special case for rejection
                    if ($status === 'rejected' && $sf['step'] === 3) { $is_active = true; $is_done = false; }
                ?>
                <div class="flex flex-col items-center z-10 flex-1">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold border-2 mb-2
                        <?= $is_done ? 'bg-navy-800 border-navy-800 text-white' : ($is_active ? 'bg-gold border-gold-500 text-navy-800' : 'bg-white border-gray-200 text-gray-300') ?>">
                        <?= $is_done ? '✓' : $sf['icon'] ?>
                    </div>
                    <div class="text-xs font-semibold text-center <?= ($is_done||$is_active) ? 'text-navy-800' : 'text-gray-400' ?>"><?= $sf['label'] ?></div>
                    <div class="text-[10px] text-center text-gray-400"><?= $sf['sublabel'] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="grid lg:grid-cols-3 gap-6">
            <!-- Data Diri -->
            <div class="lg:col-span-2 card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-navy-800">Data Pendaftaran</h2>
                    <?php if (in_array($status, ['registered'])): ?>
                    <a href="/admissions/documents.php" class="text-xs text-blue-600 hover:underline">Lengkapi Data →</a>
                    <?php endif; ?>
                </div>
                <?php if ($applicant): ?>
                <div class="grid grid-cols-2 gap-x-6 gap-y-3">
                    <?php
                    $fields = [
                        ['label'=>'Nomor Pendaftaran', 'value'=> $applicant['registration_number']],
                        ['label'=>'Nama Lengkap',       'value'=> $_SESSION['student_name']],
                        ['label'=>'Email',              'value'=> $_SESSION['student_email']],
                        ['label'=>'Jenis Kelamin',      'value'=> $applicant['gender'] === 'L' ? 'Laki-laki' : ($applicant['gender'] === 'P' ? 'Perempuan' : '-')],
                        ['label'=>'Asal Sekolah',       'value'=> $applicant['school_name']],
                        ['label'=>'Tahun Lulus',        'value'=> $applicant['graduation_year']],
                        ['label'=>'Pilihan Prodi 1',    'value'=> $applicant['major_choice_1']],
                        ['label'=>'Pilihan Prodi 2',    'value'=> $applicant['major_choice_2']],
                    ];
                    foreach ($fields as $f):
                    ?>
                    <div>
                        <div class="text-xs text-gray-400 mb-0.5"><?= $f['label'] ?></div>
                        <div class="text-sm font-medium text-gray-800"><?= $f['value'] ? htmlspecialchars($f['value']) : '<span class="text-gray-300 italic">Belum diisi</span>' ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p class="text-gray-400 text-sm">Data belum tersedia.</p>
                <?php endif; ?>
            </div>

            <!-- Sidebar Info -->
            <div class="space-y-4">
                <!-- Dokumen Status -->
                <div class="card p-5">
                    <h3 class="font-bold text-navy-800 mb-3 text-sm">Status Dokumen</h3>
                    <?php foreach ($required_docs as $dt): 
                        $doc = $docs[$dt] ?? null;
                    ?>
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <span class="text-xs text-gray-600"><?= getDocTypeLabel($dt) ?></span>
                        <?php if ($doc): ?>
                            <?php if ($doc['status'] === 'approved'): ?>
                            <span class="text-xs text-green-600 font-medium">✓ Disetujui</span>
                            <?php elseif ($doc['status'] === 'rejected'): ?>
                            <span class="text-xs text-red-600 font-medium">✗ Ditolak</span>
                            <?php else: ?>
                            <span class="text-xs text-yellow-600 font-medium">⏳ Review</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-xs text-gray-300">Belum upload</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                    <!-- Progress bar -->
                    <div class="mt-3">
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span>Progress dokumen</span>
                            <span><?= $docs_done ?>/<?= $docs_total ?></span>
                        </div>
                        <div class="bg-gray-100 rounded-full h-2">
                            <div class="bg-navy-800 h-2 rounded-full transition-all" style="width:<?= ($docs_done/$docs_total)*100 ?>%"></div>
                        </div>
                    </div>
                    <?php if ($status === 'registered' || $status === 'documents_submitted'): ?>
                    <a href="/admissions/documents.php" class="mt-3 block text-center bg-navy-800 text-white text-xs font-semibold py-2 rounded-lg hover:bg-navy-900 transition">
                        📄 Upload / Kelola Dokumen
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Quick Links -->
                <div class="card p-5">
                    <h3 class="font-bold text-navy-800 mb-3 text-sm">Aksi Cepat</h3>
                    <div class="space-y-2">
                        <?php if (in_array($status, ['accepted'])): ?>
                        <a href="/admissions/reenrollment.php" class="flex items-center gap-2 p-3 bg-green-50 text-green-800 rounded-xl text-sm font-medium hover:bg-green-100 transition">
                            💳 Lakukan Daftar Ulang
                        </a>
                        <?php endif; ?>
                        <?php if (in_array($status, ['accepted','rejected'])): ?>
                        <a href="/admissions/results.php" class="flex items-center gap-2 p-3 bg-blue-50 text-blue-800 rounded-xl text-sm font-medium hover:bg-blue-100 transition">
                            📣 Lihat Pengumuman
                        </a>
                        <?php endif; ?>
                        <?php if (in_array($status, ['enrolled'])): ?>
                        <a href="/admissions/ospek.php" class="flex items-center gap-2 p-3 bg-indigo-50 text-indigo-800 rounded-xl text-sm font-medium hover:bg-indigo-100 transition">
                            🎓 Daftar OSPEK
                        </a>
                        <?php endif; ?>
                        <a href="/admissions/documents.php" class="flex items-center gap-2 p-3 bg-gray-50 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-100 transition">
                            📄 Kelola Dokumen
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
</div>
</body>
</html>