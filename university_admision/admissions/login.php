<?php
// login.php - Login Mahasiswa
session_start();
require_once '../config.php';
require_once '../help.php';

if (isStudentLoggedIn()) { header('Location: /admissions/dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();

        if ($student && password_verify($password, $student['password'])) {
            $_SESSION['student_id']    = $student['id'];
            $_SESSION['student_name']  = $student['name'];
            $_SESSION['student_email'] = $student['email'];
            header('Location: /admissions/dashboard.php');
            exit;
        } else {
            $error = 'Email atau password salah. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | PMB Universitas Nusantara</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>tailwind.config={theme:{extend:{colors:{navy:{DEFAULT:'#1a3668',800:'#1a3668',900:'#12254a'},gold:{DEFAULT:'#c9922a',400:'#e6b85c',600:'#c9922a'}},fontFamily:{display:['Playfair Display','serif']}}}}</script>
<style>body{font-family:'Poppins',sans-serif;}</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-navy-800 to-navy-900 flex items-center justify-center p-4">

<div class="w-full max-w-md">
    <div class="text-center mb-8">
        <a href="/admissions/index.php" class="inline-flex flex-col items-center gap-2">
            <div class="w-16 h-16 bg-gold rounded-2xl flex items-center justify-center text-navy-800 font-bold text-3xl shadow-lg">U</div>
            <div style="font-family:'Playfair Display',serif" class="text-2xl font-bold text-white">Universitas Nusantara</div>
            <div class="text-white/40 text-xs uppercase tracking-wider">Portal PMB 2026</div>
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-2xl p-8">
        <h2 class="text-2xl font-bold text-navy-800 mb-1">Selamat Datang!</h2>
        <p class="text-gray-400 text-sm mb-6">Masuk untuk melanjutkan proses pendaftaran Anda.</p>

        <?php if ($error): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-xl mb-5 text-sm flex items-center gap-2">
            <span>❌</span> <?= $error ?>
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['reg'])): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-r-xl mb-5 text-sm">
            ✅ Pendaftaran berhasil! Silakan login.
        </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-800 transition"
                    placeholder="Masukkan email terdaftar" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
            </div>
            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label class="block text-sm font-semibold text-gray-700">Password</label>
                </div>
                <input type="password" name="password" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-navy-800 transition"
                    placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="w-full bg-navy-800 hover:bg-navy-900 text-white font-bold py-3.5 rounded-xl transition shadow-lg hover:shadow-xl">
                Masuk ke Portal
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Belum punya akun? <a href="/admissions/register.php" class="text-navy-800 font-semibold hover:underline">Daftar Sekarang</a>
        </p>

        <div class="mt-6 pt-5 border-t border-gray-100 text-center">
            <a href="/admissions/admin/login.php" class="text-xs text-gray-400 hover:text-gray-600">🔐 Login sebagai Admin</a>
        </div>
    </div>

    <p class="text-center text-white/30 text-xs mt-6">© <?= date('Y') ?> Universitas Nusantara. All rights reserved.</p>
</div>
</body>
</html>