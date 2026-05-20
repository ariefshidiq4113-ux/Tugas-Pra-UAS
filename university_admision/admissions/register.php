<?php
// register.php - Pendaftaran Mahasiswa Baru
session_start();
require_once '../config.php';
require_once '../help.php';

if (isStudentLoggedIn()) { header('Location: ../admissions/dashboard.php'); exit; }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = clean($_POST['name'] ?? '');
    $email    = clean($_POST['email'] ?? '');
    $phone    = clean($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$phone || !$password) {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Password dan konfirmasi password tidak cocok.';
    } else {
        // Cek email duplikat
        $stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Email sudah terdaftar. Silakan login.';
        } else {
            // Insert student
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO students (name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $phone, $hashed);
            if ($stmt->execute()) {
                $student_id = $conn->insert_id;
                // Generate registration number & create applicant record
                $reg_num = generateRegistrationNumber();
                // Pastikan unik
                while ($conn->query("SELECT id FROM applicants WHERE registration_number='$reg_num'")->num_rows > 0) {
                    $reg_num = generateRegistrationNumber();
                }
                $stmt2 = $conn->prepare("INSERT INTO applicants (student_id, registration_number, status) VALUES (?, ?, 'registered')");
                $stmt2->bind_param("is", $student_id, $reg_num);
                $stmt2->execute();
                // Auto login
                $_SESSION['student_id']   = $student_id;
                $_SESSION['student_name'] = $name;
                $_SESSION['student_email']= $email;
                setFlash('success', "Selamat datang, {$name}! Nomor pendaftaran Anda: {$reg_num}. Silakan lengkapi data pendaftaran.");
                header('Location: ../admissions/dashboard.php');
                exit;
            } else {
                $error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
            }
        }
    }
}
$page_title = 'Daftar Akun';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pendaftaran Akun | PMB Universitas Nusantara</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>tailwind.config={theme:{extend:{colors:{navy:{DEFAULT:'#1a3668',800:'#1a3668',900:'#12254a'},gold:{DEFAULT:'#c9922a',500:'#d4a843',600:'#c9922a'}},fontFamily:{display:['Playfair Display','serif'],body:['Poppins','sans-serif']}}}}</script>
<style>body{font-family:'Poppins',sans-serif;} .form-input{@apply w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 transition;}</style>
</head>
<body class="bg-gradient-to-br from-gray-100 to-blue-50 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-5xl">
    <!-- Back -->
    <a href="../admissions/index.php" class="inline-flex items-center gap-2 text-navy-800 font-medium text-sm mb-6 hover:text-gold-600">
        ← Kembali ke Beranda
    </a>

    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
        <div class="grid lg:grid-cols-5">
            <!-- Left Panel -->
            <div class="lg:col-span-2 bg-gradient-to-b from-navy-800 to-navy-900 text-white p-10 flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 bg-gold rounded-full flex items-center justify-center text-navy-800 font-bold text-2xl mb-6">U</div>
                    <h2 style="font-family:'Playfair Display',serif" class="text-3xl font-bold mb-3">Mulai Perjalananmu</h2>
                    <p class="text-white/60 text-sm leading-relaxed mb-8">Buat akun untuk memulai proses pendaftaran mahasiswa baru Universitas Nusantara 2026.</p>

                    <div class="space-y-4">
                        <?php
                        $steps_info = [
                            ['icon'=>'1', 'text'=>'Buat akun & isi formulir'],
                            ['icon'=>'2', 'text'=>'Upload dokumen persyaratan'],
                            ['icon'=>'3', 'text'=>'Tunggu pengumuman seleksi'],
                            ['icon'=>'4', 'text'=>'Daftar ulang & bayar UKT'],
                            ['icon'=>'5', 'text'=>'Ikuti OSPEK mahasiswa baru'],
                        ];
                        foreach ($steps_info as $st):
                        ?>
                        <div class="flex items-center gap-3">
                            <div class="w-7 h-7 rounded-full bg-gold/20 border border-gold/40 flex items-center justify-center text-gold-400 text-xs font-bold flex-shrink-0"><?= $st['icon'] ?></div>
                            <span class="text-sm text-white/70"><?= $st['text'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="mt-8 text-xs text-white/40">
                    © <?= date('Y') ?> Universitas Nusantara
                </div>
            </div>

            <!-- Right Panel: Form -->
            <div class="lg:col-span-3 p-10">
                <h3 class="text-2xl font-bold text-navy-800 mb-1">Buat Akun Pendaftaran</h3>
                <p class="text-gray-400 text-sm mb-6">Sudah punya akun? <a href="/admissions/login.php" class="text-blue-600 font-medium hover:underline">Masuk di sini</a></p>

                <?php if ($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-xl mb-5 text-sm">⚠️ <?= $error ?></div>
                <?php endif; ?>

                <form method="POST" class="space-y-4">
                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" class="form-input" placeholder="Masukkan nama lengkap sesuai KTP"
                            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" class="form-input" placeholder="contoh@email.com"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        <p class="text-xs text-gray-400 mt-1">Email akan digunakan untuk login dan notifikasi.</p>
                    </div>

                    <!-- No HP -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                        <input type="tel" name="phone" class="form-input" placeholder="08xxxxxxxxxx"
                            value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                    </div>

                    <!-- Password -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password" class="form-input" placeholder="Min. 6 karakter" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password <span class="text-red-500">*</span></label>
                            <input type="password" name="confirm_password" class="form-input" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="flex items-start gap-2">
                        <input type="checkbox" id="terms" name="terms" required class="mt-1">
                        <label for="terms" class="text-xs text-gray-500">
                            Saya menyatakan bahwa data yang saya isi adalah benar dan saya menyetujui <a href="#" class="text-blue-600 hover:underline">syarat & ketentuan</a> pendaftaran.
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-navy-800 hover:bg-navy-900 text-white font-bold py-3.5 rounded-xl transition shadow-lg hover:shadow-xl mt-2">
                        🚀 Buat Akun & Mulai Daftar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>