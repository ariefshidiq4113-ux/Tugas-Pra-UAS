<?php
// documents.php - Upload Dokumen Pendaftaran
session_start();
require_once 'config.php';

requireStudentLogin();

$student_id = $_SESSION['student_id'];
$applicant  = getApplicant($conn, $student_id);
if (!$applicant) { header('Location: /admissions/dashboard.php'); exit; }

$applicant_id = $applicant['id'];
$status = $applicant['status'];

// Proses upload dokumen
$msg = '';
$msg_type = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {
    // Simpan data pribadi & pendidikan
    $nik          = clean($_POST['nik'] ?? '');
    $birth_place  = clean($_POST['birth_place'] ?? '');
    $birth_date   = clean($_POST['birth_date'] ?? '');
    $gender       = clean($_POST['gender'] ?? '');
    $religion     = clean($_POST['religion'] ?? '');
    $address      = clean($_POST['address'] ?? '');
    $province     = clean($_POST['province'] ?? '');
    $city         = clean($_POST['city'] ?? '');
    $school_name  = clean($_POST['school_name'] ?? '');
    $school_addr  = clean($_POST['school_address'] ?? '');
    $grad_year    = clean($_POST['graduation_year'] ?? '');
    $major1       = clean($_POST['major_choice_1'] ?? '');
    $major2       = clean($_POST['major_choice_2'] ?? '');

    $stmt = $conn->prepare("UPDATE applicants SET nik=?,birth_place=?,birth_date=?,gender=?,religion=?,address=?,province=?,city=?,school_name=?,school_address=?,graduation_year=?,major_choice_1=?,major_choice_2=? WHERE id=?");
    $stmt->bind_param("sssssssssssssi", $nik,$birth_place,$birth_date,$gender,$religion,$address,$province,$city,$school_name,$school_addr,$grad_year,$major1,$major2,$applicant_id);
    if ($stmt->execute()) {
        $msg = 'Data pribadi berhasil disimpan.';
        $msg_type = 'success';
        $applicant = getApplicant($conn, $student_id); // refresh
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_doc'])) {
    $doc_type = clean($_POST['doc_type'] ?? '');
    $allowed_types = ['ktp','ijazah','transkrip','foto','surat_lulus'];
    
    if (!in_array($doc_type, $allowed_types)) {
        $msg = 'Tipe dokumen tidak valid.'; $msg_type = 'error';
    } elseif (empty($_FILES['doc_file']['name'])) {
        $msg = 'Pilih file yang akan diupload.'; $msg_type = 'error';
    } else {
        $upload = uploadDocument($_FILES['doc_file'], $applicant_id, $doc_type);
        if ($upload['success']) {
            // Hapus dokumen lama jika ada
            $stmt = $conn->prepare("DELETE FROM documents WHERE applicant_id=? AND doc_type=?");
            $stmt->bind_param("is", $applicant_id, $doc_type);
            $stmt->execute();
            // Insert baru
            $stmt = $conn->prepare("INSERT INTO documents (applicant_id, doc_type, original_name, file_name) VALUES (?,?,?,?)");
            $stmt->bind_param("isss", $applicant_id, $doc_type, $upload['original_name'], $upload['file_name']);
            $stmt->execute();
            // Update status jika masih registered
            if ($status === 'registered') {
                $conn->query("UPDATE applicants SET status='documents_submitted' WHERE id=$applicant_id");
                $status = 'documents_submitted';
            }
            $msg = "Dokumen '" . getDocTypeLabel($doc_type) . "' berhasil diupload!";
            $msg_type = 'success';
        } else {
            $msg = $upload['message']; $msg_type = 'error';
        }
    }
}

// Submit for review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    // Cek semua dok diupload
    $doc_count = $conn->query("SELECT COUNT(*) as c FROM documents WHERE applicant_id=$applicant_id")->fetch_assoc()['c'];
    if ($doc_count < 3) {
        $msg = 'Upload minimal 3 dokumen sebelum submit untuk review.'; $msg_type = 'error';
    } else {
        $conn->query("UPDATE applicants SET status='under_review' WHERE id=$applicant_id");
        $status = 'under_review';
        $applicant['status'] = 'under_review';
        $msg = 'Dokumen berhasil disubmit untuk review! Tim kami akan memproses dalam 1-3 hari kerja.';
        $msg_type = 'success';
    }
}

// Ambil dokumen yang sudah ada
$stmt = $conn->prepare("SELECT * FROM documents WHERE applicant_id = ?");
$stmt->bind_param("i", $applicant_id);
$stmt->execute();
$result = $stmt->get_result();
$uploaded_docs = [];
while ($row = $result->fetch_assoc()) $uploaded_docs[$row['doc_type']] = $row;

$required_docs = ['ktp','ijazah','transkrip','foto','surat_lulus'];
$active_nav = 'documents';
$page_title = 'Upload Dokumen';

$programs = ['Teknik Informatika','Manajemen Bisnis','Hukum','Kedokteran','Teknik Sipil','Psikologi','Akuntansi','Pendidikan Bahasa Inggris','Teknik Elektro','Ilmu Komunikasi','Farmasi','Keperawatan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Dokumen | PMB Universitas Nusantara</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>tailwind.config={theme:{extend:{colors:{navy:{DEFAULT:'#1a3668',800:'#1a3668',900:'#12254a'},gold:{DEFAULT:'#c9922a',500:'#d4a843',600:'#c9922a'}},fontFamily:{display:['Playfair Display','serif'],body:['Poppins','sans-serif']}}}}</script>
<style>
body{font-family:'Poppins',sans-serif;}
.card{background:white;border-radius:1rem;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #f3f4f6;}
.form-input{width:100%;border:1px solid #e5e7eb;border-radius:.75rem;padding:.625rem 1rem;font-size:.875rem;outline:none;transition:all .2s;}
.form-input:focus{border-color:#1a3668;box-shadow:0 0 0 3px rgba(26,54,104,.1);}
.form-label{display:block;font-size:.875rem;font-weight:600;color:#374151;margin-bottom:.375rem;}
.nav-link{display:flex;align-items:center;gap:.75rem;padding:.625rem 1rem;border-radius:.5rem;font-size:.875rem;font-weight:500;transition:all .2s;color:rgba(255,255,255,.7);}
.nav-link:hover{background:rgba(255,255,255,.1);color:white;}
.nav-link.active{background:#c9922a;color:#1a3668;font-weight:600;}
</style>
</head>
<body class="bg-gray-50">
<div class="flex min-h-screen">
<?php include 'includes/nav.php'; ?>

<div class="flex-1 ml-64">
    <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between sticky top-0 z-20">
        <div>
            <h1 class="text-xl font-bold text-navy-800">Upload Dokumen Pendaftaran</h1>
            <p class="text-sm text-gray-400">Langkah 2: Seleksi Berkas</p>
        </div>
        <?= getStatusBadge($status) ?>
    </header>

    <main class="p-8">
        <!-- Alert -->
        <?php if ($msg): ?>
        <div class="<?= $msg_type==='success'?'bg-green-50 border-green-500 text-green-800':'bg-red-50 border-red-500 text-red-800' ?> border-l-4 p-4 rounded-r-xl mb-6 text-sm">
            <?= htmlspecialchars($msg) ?>
        </div>
        <?php endif; ?>

        <?php if (in_array($status, ['under_review','accepted','rejected','enrolled','ospek_registered','completed'])): ?>
        <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-5 mb-6 text-sm">
            ℹ️ <?= $status==='under_review' ? 'Dokumen Anda sedang dalam proses review oleh tim seleksi.' : 'Dokumen Anda telah selesai diproses.' ?> Upload baru tidak dapat dilakukan.
        </div>
        <?php endif; ?>

        <div class="grid lg:grid-cols-3 gap-6">
            <!-- Left: Data Pribadi Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Data Pribadi -->
                <div class="card p-6">
                    <h2 class="font-bold text-navy-800 mb-5">📝 Data Pribadi & Pendidikan</h2>
                    <?php $locked = !in_array($status, ['registered','documents_submitted']); ?>
                    <form method="POST">
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="col-span-2">
                                <label class="form-label">NIK (Nomor Induk Kependudukan)</label>
                                <input type="text" name="nik" class="form-input" maxlength="16" value="<?= htmlspecialchars($applicant['nik']??'') ?>" <?= $locked?'disabled':'' ?>>
                            </div>
                            <div>
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="birth_place" class="form-input" value="<?= htmlspecialchars($applicant['birth_place']??'') ?>" <?= $locked?'disabled':'' ?>>
                            </div>
                            <div>
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="birth_date" class="form-input" value="<?= htmlspecialchars($applicant['birth_date']??'') ?>" <?= $locked?'disabled':'' ?>>
                            </div>
                            <div>
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="gender" class="form-input" <?= $locked?'disabled':'' ?>>
                                    <option value="">-- Pilih --</option>
                                    <option value="L" <?= $applicant['gender']==='L'?'selected':'' ?>>Laki-laki</option>
                                    <option value="P" <?= $applicant['gender']==='P'?'selected':'' ?>>Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Agama</label>
                                <select name="religion" class="form-input" <?= $locked?'disabled':'' ?>>
                                    <option value="">-- Pilih --</option>
                                    <?php foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $r): ?>
                                    <option value="<?= $r ?>" <?= $applicant['religion']===$r?'selected':'' ?>><?= $r ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-span-2">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="address" class="form-input" rows="2" <?= $locked?'disabled':'' ?>><?= htmlspecialchars($applicant['address']??'') ?></textarea>
                            </div>
                            <div>
                                <label class="form-label">Provinsi</label>
                                <input type="text" name="province" class="form-input" value="<?= htmlspecialchars($applicant['province']??'') ?>" <?= $locked?'disabled':'' ?>>
                            </div>
                            <div>
                                <label class="form-label">Kota / Kabupaten</label>
                                <input type="text" name="city" class="form-input" value="<?= htmlspecialchars($applicant['city']??'') ?>" <?= $locked?'disabled':'' ?>>
                            </div>
                        </div>
                        <hr class="my-4 border-gray-100">
                        <h3 class="font-semibold text-navy-800 mb-3 text-sm">Data Pendidikan</h3>
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="col-span-2">
                                <label class="form-label">Nama Sekolah Asal (SMA/SMK/MA)</label>
                                <input type="text" name="school_name" class="form-input" value="<?= htmlspecialchars($applicant['school_name']??'') ?>" <?= $locked?'disabled':'' ?>>
                            </div>
                            <div>
                                <label class="form-label">Alamat Sekolah</label>
                                <input type="text" name="school_address" class="form-input" value="<?= htmlspecialchars($applicant['school_address']??'') ?>" <?= $locked?'disabled':'' ?>>
                            </div>
                            <div>
                                <label class="form-label">Tahun Lulus</label>
                                <select name="graduation_year" class="form-input" <?= $locked?'disabled':'' ?>>
                                    <option value="">-- Pilih --</option>
                                    <?php for($y=date('Y'); $y>=2020; $y--): ?>
                                    <option value="<?=$y?>" <?= $applicant['graduation_year']==$y?'selected':'' ?>><?=$y?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Pilihan Program Studi 1 <span class="text-red-500">*</span></label>
                                <select name="major_choice_1" class="form-input" <?= $locked?'disabled':'' ?>>
                                    <option value="">-- Pilih Prodi --</option>
                                    <?php foreach($programs as $p): ?>
                                    <option value="<?=$p?>" <?= $applicant['major_choice_1']===$p?'selected':'' ?>><?=$p?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Pilihan Program Studi 2</label>
                                <select name="major_choice_2" class="form-input" <?= $locked?'disabled':'' ?>>
                                    <option value="">-- Pilih Prodi (Opsional) --</option>
                                    <?php foreach($programs as $p): ?>
                                    <option value="<?=$p?>" <?= $applicant['major_choice_2']===$p?'selected':'' ?>><?=$p?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <?php if (!$locked): ?>
                        <button type="submit" name="save_profile" class="bg-navy-800 text-white font-semibold px-6 py-2.5 rounded-xl hover:bg-navy-900 transition text-sm">
                            💾 Simpan Data Pribadi
                        </button>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Upload Dokumen -->
                <div class="card p-6">
                    <h2 class="font-bold text-navy-800 mb-2">📁 Upload Dokumen</h2>
                    <p class="text-xs text-gray-400 mb-5">Format: JPG, PNG, atau PDF. Ukuran maksimal 5MB per file.</p>

                    <?php if (!$locked): ?>
                    <form method="POST" enctype="multipart/form-data" class="mb-6 p-4 bg-blue-50 border border-blue-100 rounded-xl">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Jenis Dokumen</label>
                                <select name="doc_type" class="form-input" required>
                                    <option value="">-- Pilih Jenis Dokumen --</option>
                                    <?php foreach($required_docs as $dt): ?>
                                    <option value="<?= $dt ?>"><?= getDocTypeLabel($dt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Pilih File</label>
                                <input type="file" name="doc_file" class="form-input bg-white" accept=".jpg,.jpeg,.png,.pdf" required>
                            </div>
                        </div>
                        <button type="submit" name="upload_doc" class="mt-3 bg-blue-700 text-white font-semibold px-5 py-2 rounded-xl hover:bg-blue-800 transition text-sm">
                            ⬆️ Upload Dokumen
                        </button>
                    </form>
                    <?php endif; ?>

                    <!-- List Dokumen -->
                    <div class="space-y-3">
                        <?php foreach ($required_docs as $dt):
                            $doc = $uploaded_docs[$dt] ?? null;
                        ?>
                        <div class="flex items-center gap-4 p-3 rounded-xl <?= $doc ? 'bg-green-50 border border-green-100' : 'bg-gray-50 border border-dashed border-gray-200' ?>">
                            <div class="text-2xl"><?= $doc ? ($doc['status']==='approved' ? '✅' : ($doc['status']==='rejected' ? '❌' : '📎')) : '📋' ?></div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-gray-800"><?= getDocTypeLabel($dt) ?></div>
                                <?php if ($doc): ?>
                                <div class="text-xs text-gray-400 truncate"><?= htmlspecialchars($doc['original_name']) ?></div>
                                <?php if ($doc['notes']): ?>
                                <div class="text-xs text-red-600 mt-0.5">Catatan: <?= htmlspecialchars($doc['notes']) ?></div>
                                <?php endif; ?>
                                <?php else: ?>
                                <div class="text-xs text-gray-400">Belum diupload</div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <?php if ($doc): ?>
                                    <?php if ($doc['status']==='approved'): ?>
                                    <span class="text-xs bg-green-100 text-green-700 font-medium px-2 py-1 rounded-lg">Disetujui</span>
                                    <?php elseif ($doc['status']==='rejected'): ?>
                                    <span class="text-xs bg-red-100 text-red-700 font-medium px-2 py-1 rounded-lg">Ditolak</span>
                                    <?php else: ?>
                                    <span class="text-xs bg-yellow-100 text-yellow-700 font-medium px-2 py-1 rounded-lg">Menunggu</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                <span class="text-xs bg-gray-100 text-gray-400 px-2 py-1 rounded-lg">Wajib</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right: Submit Panel -->
            <div class="space-y-4">
                <div class="card p-5">
                    <h3 class="font-bold text-navy-800 mb-3">Checklist Pendaftaran</h3>
                    <?php
                    $checks = [
                        ['label'=>'Data pribadi diisi',   'done'=> !empty($applicant['nik'])],
                        ['label'=>'Data pendidikan diisi', 'done'=> !empty($applicant['school_name'])],
                        ['label'=>'Pilihan prodi dipilih', 'done'=> !empty($applicant['major_choice_1'])],
                    ];
                    foreach ($required_docs as $dt) {
                        $checks[] = ['label'=>getDocTypeLabel($dt), 'done'=> isset($uploaded_docs[$dt])];
                    }
                    $all_done = array_reduce($checks, fn($c,$ch)=>$c&&$ch['done'], true);
                    foreach ($checks as $ch):
                    ?>
                    <div class="flex items-center gap-2 py-2 border-b border-gray-50 last:border-0">
                        <span class="<?= $ch['done']?'text-green-500':'text-gray-200' ?>"><?= $ch['done']?'✓':'○' ?></span>
                        <span class="text-xs <?= $ch['done']?'text-gray-700':'text-gray-400' ?>"><?= $ch['label'] ?></span>
                    </div>
                    <?php endforeach; ?>

                    <?php if (in_array($status, ['registered','documents_submitted'])): ?>
                    <form method="POST" class="mt-4">
                        <button type="submit" name="submit_review" class="w-full <?= $all_done?'bg-navy-800 hover:bg-navy-900':'bg-gray-200 text-gray-400 cursor-not-allowed' ?> text-white font-bold py-3 rounded-xl transition text-sm" <?= $all_done?'':'disabled' ?>>
                            🚀 Submit untuk Review
                        </button>
                        <?php if (!$all_done): ?>
                        <p class="text-xs text-gray-400 text-center mt-2">Lengkapi semua data dan dokumen terlebih dahulu.</p>
                        <?php endif; ?>
                    </form>
                    <?php elseif ($status === 'under_review'): ?>
                    <div class="mt-4 bg-amber-50 text-amber-800 text-xs text-center p-3 rounded-xl">
                        ⏳ Dokumen sedang direview (1-3 hari kerja)
                    </div>
                    <?php endif; ?>
                </div>

                <div class="card p-5">
                    <h3 class="font-bold text-navy-800 mb-2 text-sm">Panduan Dokumen</h3>
                    <ul class="space-y-2 text-xs text-gray-500">
                        <li>• KTP/Kartu Identitas: scan/foto jelas</li>
                        <li>• Ijazah: legalisir atau scan asli</li>
                        <li>• Transkrip/Rapor: semester akhir</li>
                        <li>• Pas Foto 3x4: latar merah terbaru</li>
                        <li>• Surat Keterangan Lulus: dari sekolah</li>
                        <li class="text-amber-600 font-medium">• Pastikan dokumen terbaca dengan jelas</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>
</div>
</div>
</body>
</html>