<?php
// reenrollment.php - Daftar Ulang & Pembayaran
session_start();
require_once 'config.php';
require_once 'help.php';
requireStudentLogin();

$applicant = getApplicant($conn, $_SESSION['student_id']);
$status    = $applicant['status'] ?? '';

if (!in_array($status, ['accepted','enrolled','ospek_registered','completed'])) {
    header('Location: /admissions/dashboard.php'); exit;
}

// Ambil data payment
$payment = null;
if ($applicant) {
    $stmt = $conn->prepare("SELECT * FROM payments WHERE applicant_id = ?");
    $stmt->bind_param("i", $applicant['id']);
    $stmt->execute();
    $payment = $stmt->get_result()->fetch_assoc();
}

$msg = ''; $msg_type = 'info';

// Proses submit bukti pembayaran
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_payment']) && $status === 'accepted' && !$payment) {
    $method    = clean($_POST['payment_method'] ?? '');
    $bank      = clean($_POST['bank_name'] ?? '');
    $holder    = clean($_POST['account_holder'] ?? '');
    $amount    = 5000000; // Default UKT

    $proof_file = null;
    if (!empty($_FILES['proof_file']['name'])) {
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/admissions/uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        $ext = strtolower(pathinfo($_FILES['proof_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','pdf'])) {
            $proof_file = 'PAYMENT_' . $applicant['id'] . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['proof_file']['tmp_name'], $upload_dir . $proof_file);
        }
    }

    $stmt = $conn->prepare("INSERT INTO payments (applicant_id, amount, payment_method, bank_name, account_holder, proof_file) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("idssss", $applicant['id'], $amount, $method, $bank, $holder, $proof_file);
    if ($stmt->execute()) {
        $msg = 'Bukti pembayaran berhasil dikirim! Admin akan memverifikasi dalam 1x24 jam.';
        $msg_type = 'success';
        // Refresh payment
        $stmt2 = $conn->prepare("SELECT * FROM payments WHERE applicant_id = ?");
        $stmt2->bind_param("i", $applicant['id']);
        $stmt2->execute();
        $payment = $stmt2->get_result()->fetch_assoc();
    } else {
        $msg = 'Terjadi kesalahan. Silakan coba lagi.'; $msg_type = 'error';
    }
}

$active_nav = 'reenrollment';
$page_title = 'Daftar Ulang';

$ukt_amount = 5000000;
$bank_accounts = [
    ['bank'=>'BNI', 'no'=>'12345678', 'name'=>'Universitas Nusantara'],
    ['bank'=>'BCA', 'no'=>'87654321', 'name'=>'Universitas Nusantara'],
    ['bank'=>'Mandiri', 'no'=>'11223344', 'name'=>'Universitas Nusantara'],
    ['bank'=>'BSI', 'no'=>'99887766', 'name'=>'Universitas Nusantara'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Ulang | PMB Universitas Nusantara</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>tailwind.config={theme:{extend:{colors:{navy:{DEFAULT:'#1a3668',800:'#1a3668',900:'#12254a'},gold:{DEFAULT:'#c9922a',500:'#d4a843',600:'#c9922a'}},fontFamily:{display:['Playfair Display','serif']}}}}</script>
<style>
body{font-family:'Poppins',sans-serif;}
.card{background:white;border-radius:1rem;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #f3f4f6;}
.form-input{width:100%;border:1px solid #e5e7eb;border-radius:.75rem;padding:.625rem 1rem;font-size:.875rem;outline:none;transition:all .2s;}
.form-input:focus{border-color:#1a3668;box-shadow:0 0 0 3px rgba(26,54,104,.1);}
.nav-link{display:flex;align-items:center;gap:.75rem;padding:.625rem 1rem;border-radius:.5rem;font-size:.875rem;font-weight:500;transition:all .2s;color:rgba(255,255,255,.7);}
.nav-link:hover{background:rgba(255,255,255,.1);color:white;}
.nav-link.active{background:#c9922a;color:#1a3668;font-weight:600;}
</style>
</head>
<body class="bg-gray-50">
<div class="flex min-h-screen">
<?php include 'includes/nav.php'; ?>

<div class="flex-1 ml-64">
    <header class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-20">
        <h1 class="text-xl font-bold text-navy-800">Daftar Ulang & Pembayaran UKT</h1>
        <p class="text-sm text-gray-400">Langkah 4: Registrasi Ulang Mahasiswa Baru</p>
    </header>

    <main class="p-8">
        <?php if ($msg): ?>
        <div class="<?= $msg_type==='success'?'bg-green-50 border-green-500 text-green-800':'bg-red-50 border-red-500 text-red-800' ?> border-l-4 p-4 rounded-r-xl mb-6 text-sm">
            <?= htmlspecialchars($msg) ?>
        </div>
        <?php endif; ?>

        <?php if (in_array($status, ['enrolled','ospek_registered','completed'])): ?>
        <!-- Sudah Enrolled -->
        <div class="max-w-2xl mx-auto">
            <div class="card p-8 text-center mb-6">
                <div class="text-6xl mb-4">✅</div>
                <h2 class="text-2xl font-bold text-navy-800 mb-2">Daftar Ulang Selesai!</h2>
                <p class="text-gray-500 text-sm mb-6">Pembayaran UKT Anda telah terverifikasi. Selamat bergabung di Universitas Nusantara!</p>
                <?php if ($payment): ?>
                <div class="bg-green-50 border border-green-100 rounded-xl p-5 text-left mb-5">
                    <h3 class="font-bold text-green-800 mb-3">Detail Pembayaran</h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div><div class="text-xs text-gray-400">Jumlah Bayar</div><div class="font-bold text-green-700"><?= formatRupiah($payment['amount']) ?></div></div>
                        <div><div class="text-xs text-gray-400">Metode</div><div class="font-medium"><?= htmlspecialchars($payment['bank_name']) ?></div></div>
                        <div><div class="text-xs text-gray-400">Status</div><div><span class="text-green-600 font-semibold">✓ Terverifikasi</span></div></div>
                        <div><div class="text-xs text-gray-400">Tanggal Verifikasi</div><div class="font-medium"><?= formatDate($payment['verified_at']) ?></div></div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if (!in_array($status, ['ospek_registered','completed'])): ?>
                <a href="/admissions/ospek.php" class="block bg-navy-800 text-white font-bold py-3.5 rounded-xl hover:bg-navy-900 transition">
                    🎓 Daftar OSPEK Sekarang →
                </a>
                <?php else: ?>
                <a href="/admissions/ospek.php" class="block border-2 border-navy-800 text-navy-800 font-bold py-3.5 rounded-xl hover:bg-navy-50 transition">
                    🎓 Lihat Info OSPEK
                </a>
                <?php endif; ?>
            </div>
        </div>

        <?php elseif ($payment && $payment['status'] === 'pending'): ?>
        <!-- Payment pending verification -->
        <div class="max-w-2xl mx-auto">
            <div class="card p-8 text-center mb-6">
                <div class="text-6xl mb-4">⏳</div>
                <h2 class="text-2xl font-bold text-navy-800 mb-2">Menunggu Verifikasi</h2>
                <p class="text-gray-500 text-sm mb-5">Bukti pembayaran Anda sedang diverifikasi oleh admin. Proses ini membutuhkan 1×24 jam kerja.</p>
                <div class="bg-amber-50 border border-amber-100 rounded-xl p-5 text-left">
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div><div class="text-xs text-gray-400">Jumlah</div><div class="font-bold"><?= formatRupiah($payment['amount']) ?></div></div>
                        <div><div class="text-xs text-gray-400">Bank</div><div class="font-medium"><?= htmlspecialchars($payment['bank_name']) ?></div></div>
                        <div><div class="text-xs text-gray-400">Dikirim</div><div class="font-medium"><?= formatDate($payment['created_at']) ?></div></div>
                        <div><div class="text-xs text-gray-400">Status</div><div class="text-amber-600 font-semibold">⏳ Menunggu Verifikasi</div></div>
                    </div>
                </div>
            </div>
        </div>

        <?php elseif ($payment && $payment['status'] === 'rejected'): ?>
        <!-- Payment rejected -->
        <div class="max-w-2xl mx-auto">
            <div class="card p-6 mb-6">
                <div class="bg-red-50 border border-red-200 rounded-xl p-5 text-center mb-5">
                    <div class="text-4xl mb-2">❌</div>
                    <div class="font-bold text-red-800">Bukti Pembayaran Ditolak</div>
                    <?php if ($payment['admin_notes']): ?>
                    <div class="text-sm text-red-700 mt-1"><?= htmlspecialchars($payment['admin_notes']) ?></div>
                    <?php endif; ?>
                </div>
                <p class="text-sm text-gray-600 mb-4">Silakan upload ulang bukti pembayaran yang valid.</p>
                <!-- Tombol upload ulang - redirect ke form baru -->
                <a href="?retry=1" class="block bg-navy-800 text-white text-center font-bold py-3 rounded-xl hover:bg-navy-900 transition">Upload Ulang Bukti Pembayaran</a>
            </div>
        </div>

        <?php else: ?>
        <!-- Form Daftar Ulang -->
        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-5">
                <!-- Info Tagihan -->
                <div class="card overflow-hidden">
                    <div class="bg-gradient-to-r from-navy-800 to-navy-900 text-white p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="text-white/60 text-sm mb-1">Tagihan Uang Kuliah Tunggal (UKT)</div>
                                <div class="text-3xl font-bold"><?= formatRupiah($ukt_amount) ?></div>
                                <div class="text-white/60 text-sm mt-1"><?= htmlspecialchars($applicant['accepted_major'] ?? $applicant['major_choice_1']) ?></div>
                            </div>
                            <div class="bg-white/10 rounded-xl p-3 text-center">
                                <div class="text-xs text-white/60 mb-1">No. Pendaftaran</div>
                                <div class="font-bold text-sm"><?= htmlspecialchars($applicant['registration_number']) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 bg-amber-50 border-t border-amber-100">
                        <div class="flex items-center gap-2 text-amber-800 text-sm">
                            <span>⏰</span>
                            <span>Batas Pembayaran: <strong>30 Juni 2026</strong> — <?= max(0, (int)((strtotime('2026-06-30') - time()) / 86400)) ?> hari lagi</span>
                        </div>
                    </div>
                </div>

                <!-- Rekening Tujuan -->
                <div class="card p-6">
                    <h3 class="font-bold text-navy-800 mb-4">🏦 Rekening Pembayaran</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <?php foreach ($bank_accounts as $ba): ?>
                        <div class="border border-gray-100 rounded-xl p-4 hover:border-navy-800 cursor-pointer transition">
                            <div class="font-bold text-navy-800 text-sm mb-1"><?= $ba['bank'] ?></div>
                            <div class="text-gray-600 font-mono text-sm"><?= $ba['no'] ?></div>
                            <div class="text-xs text-gray-400 mt-0.5">a.n. <?= $ba['name'] ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-4 bg-blue-50 border border-blue-100 rounded-xl p-4 text-sm text-blue-800">
                        <strong>Petunjuk Transfer:</strong>
                        <ol class="list-decimal list-inside mt-2 space-y-1 text-blue-700">
                            <li>Transfer sejumlah <strong><?= formatRupiah($ukt_amount) ?></strong> ke salah satu rekening di atas</li>
                            <li>Cantumkan nomor pendaftaran <strong><?= htmlspecialchars($applicant['registration_number']) ?></strong> sebagai berita transfer</li>
                            <li>Simpan bukti transfer</li>
                            <li>Upload bukti transfer di form berikut</li>
                        </ol>
                    </div>
                </div>

                <!-- Form Upload Bukti -->
                <div class="card p-6">
                    <h3 class="font-bold text-navy-800 mb-4">📋 Form Konfirmasi Pembayaran</h3>
                    <form method="POST" enctype="multipart/form-data" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Metode Pembayaran</label>
                                <select name="payment_method" class="form-input" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="transfer_bank">Transfer Bank</option>
                                    <option value="virtual_account">Virtual Account</option>
                                    <option value="tunai">Tunai (Kasir Kampus)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Bank Asal Transfer</label>
                                <input type="text" name="bank_name" class="form-input" placeholder="contoh: BCA, Mandiri, BNI..." required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Pemilik Rekening</label>
                            <input type="text" name="account_holder" class="form-input" placeholder="Nama sesuai buku tabungan" value="<?= htmlspecialchars($_SESSION['student_name']) ?>" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Upload Bukti Transfer <span class="text-red-500">*</span></label>
                            <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" class="form-input bg-white" required>
                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, PDF. Maks 5MB.</p>
                        </div>
                        <button type="submit" name="submit_payment" class="w-full bg-navy-800 hover:bg-navy-900 text-white font-bold py-4 rounded-xl transition shadow-lg text-lg">
                            💳 Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div class="space-y-4">
                <div class="card p-5">
                    <h3 class="font-bold text-navy-800 mb-3 text-sm">Rincian Biaya</h3>
                    <div class="space-y-2">
                        <?php
                        $items = [
                            ['label'=>'UKT Semester 1', 'amount'=>4000000],
                            ['label'=>'Biaya OSPEK', 'amount'=>500000],
                            ['label'=>'Biaya Almamater', 'amount'=>300000],
                            ['label'=>'Biaya Administrasi', 'amount'=>200000],
                        ];
                        foreach ($items as $it):
                        ?>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600"><?= $it['label'] ?></span>
                            <span class="font-medium"><?= formatRupiah($it['amount']) ?></span>
                        </div>
                        <?php endforeach; ?>
                        <div class="border-t border-gray-100 pt-2 flex justify-between font-bold">
                            <span class="text-navy-800">Total</span>
                            <span class="text-navy-800"><?= formatRupiah($ukt_amount) ?></span>
                        </div>
                    </div>
                </div>

                <div class="card p-5">
                    <h3 class="font-bold text-navy-800 mb-3 text-sm">Kontak PMB</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <div>📞 (0231) 123-456</div>
                        <div>📧 pmb@universitas.ac.id</div>
                        <div>💬 WhatsApp: 08123456789</div>
                        <div class="text-xs text-gray-400 mt-2">Jam layanan: Senin-Jumat 08.00-16.00</div>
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