<?php
// =============================================
// config/functions.php
// Helper Functions Global
// =============================================

// --- Session & Auth ---

function isStudentLoggedIn() {
    return isset($_SESSION['student_id']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireStudentLogin() {
    if (!isStudentLoggedIn()) {
        header('Location: /admissions/login.php');
        exit;
    }
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: /admissions/admin/login.php');
        exit;
    }
}

// --- Registration Number Generator ---

function generateRegistrationNumber() {
    $year = date('Y');
    $random = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
    return "PMB-{$year}-{$random}";
}

// --- Status Helper ---

function getStatusLabel($status) {
    $labels = [
        'registered'           => ['text' => 'Terdaftar', 'color' => 'blue'],
        'documents_submitted'  => ['text' => 'Dokumen Dikirim', 'color' => 'purple'],
        'under_review'         => ['text' => 'Sedang Diseleksi', 'color' => 'yellow'],
        'accepted'             => ['text' => 'Diterima', 'color' => 'green'],
        'rejected'             => ['text' => 'Tidak Diterima', 'color' => 'red'],
        'enrolled'             => ['text' => 'Sudah Daftar Ulang', 'color' => 'teal'],
        'ospek_registered'     => ['text' => 'Terdaftar OSPEK', 'color' => 'indigo'],
        'completed'            => ['text' => 'Selesai', 'color' => 'gray'],
    ];
    return $labels[$status] ?? ['text' => ucfirst($status), 'color' => 'gray'];
}

function getStatusBadge($status) {
    $info = getStatusLabel($status);
    $color = $info['color'];
    $colorMap = [
        'blue'   => 'bg-blue-100 text-blue-800',
        'purple' => 'bg-purple-100 text-purple-800',
        'yellow' => 'bg-yellow-100 text-yellow-800',
        'green'  => 'bg-green-100 text-green-800',
        'red'    => 'bg-red-100 text-red-800',
        'teal'   => 'bg-teal-100 text-teal-800',
        'indigo' => 'bg-indigo-100 text-indigo-800',
        'gray'   => 'bg-gray-100 text-gray-800',
    ];
    $cls = $colorMap[$color] ?? 'bg-gray-100 text-gray-800';
    return "<span class=\"inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {$cls}\">{$info['text']}</span>";
}

// --- Step Number ---

function getStepNumber($status) {
    $steps = [
        'registered'           => 1,
        'documents_submitted'  => 2,
        'under_review'         => 2,
        'accepted'             => 3,
        'rejected'             => 3,
        'enrolled'             => 4,
        'ospek_registered'     => 5,
        'completed'            => 5,
    ];
    return $steps[$status] ?? 1;
}

// --- Document Type Labels ---

function getDocTypeLabel($type) {
    $labels = [
        'ktp'            => 'KTP / Kartu Identitas',
        'ijazah'         => 'Ijazah / Surat Keterangan Lulus',
        'transkrip'      => 'Transkrip Nilai / Rapor',
        'foto'           => 'Pas Foto 3x4 (latar merah)',
        'surat_lulus'    => 'Surat Keterangan Lulus',
    ];
    return $labels[$type] ?? ucfirst($type);
}

// --- Flash Messages ---

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlash() {
    $flash = getFlash();
    if (!$flash) return '';
    $colors = [
        'success' => 'bg-green-50 border-green-500 text-green-800',
        'error'   => 'bg-red-50 border-red-500 text-red-800',
        'warning' => 'bg-yellow-50 border-yellow-500 text-yellow-800',
        'info'    => 'bg-blue-50 border-blue-500 text-blue-800',
    ];
    $cls = $colors[$flash['type']] ?? $colors['info'];
    $icon = ['success'=>'✓','error'=>'✗','warning'=>'⚠','info'=>'ℹ'][$flash['type']] ?? 'ℹ';
    return "<div class=\"border-l-4 p-4 mb-4 {$cls} rounded-r\">
        <div class=\"flex items-center gap-2\">
            <span class=\"font-bold\">{$icon}</span>
            <span>{$flash['message']}</span>
        </div>
    </div>";
}

// --- Sanitize ---

function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// --- Date Format Indonesia ---

function formatDate($date) {
    if (!$date) return '-';
    $months = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $d = date('j', strtotime($date));
    $m = $months[(int)date('n', strtotime($date))];
    $y = date('Y', strtotime($date));
    return "{$d} {$m} {$y}";
}

// --- Currency Format ---

function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

// --- Get Applicant by Student ID ---

function getApplicant($conn, $student_id) {
    $stmt = $conn->prepare("SELECT * FROM applicants WHERE student_id = ?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// --- Upload File ---

function uploadDocument($file, $applicant_id, $doc_type) {
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/admissions/uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    
    $allowed = ['jpg','jpeg','png','pdf'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed)) {
        return ['success' => false, 'message' => 'Format file tidak didukung. Gunakan JPG, PNG, atau PDF.'];
    }
    
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Ukuran file maksimal 5MB.'];
    }
    
    $file_name = "DOC_{$applicant_id}_{$doc_type}_" . time() . ".{$ext}";
    $dest = $upload_dir . $file_name;
    
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return ['success' => true, 'file_name' => $file_name, 'original_name' => $file['name']];
    }
    return ['success' => false, 'message' => 'Gagal mengupload file. Cek permission folder uploads.'];
}

// NIM Generator
function generateNIM($applicant_id) {
    $year = date('Y');
    return $year . str_pad($applicant_id, 6, '0', STR_PAD_LEFT);
}