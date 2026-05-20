<?php
// includes/nav.php
// Navigasi sidebar untuk halaman mahasiswa
// Requires: $applicant (array dari tabel applicants)
//           $active_nav (string: 'dashboard','documents','results','reenrollment','ospek')
?>
<div class="bg-navy-800 text-white w-64 min-h-screen flex flex-col fixed left-0 top-0 z-30 shadow-xl">
    <!-- Logo -->
    <div class="p-5 border-b border-white/10">
        <a href="/admissions/index.php" class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gold rounded-full flex items-center justify-center text-navy-800 font-bold text-xl shadow">U</div>
            <div>
                <div class="font-display font-bold text-sm leading-tight">Universitas Nusantara</div>
                <div class="text-[10px] text-white/50 uppercase tracking-wider">Portal Mahasiswa PMB</div>
            </div>
        </a>
    </div>

    <!-- User Info -->
    <div class="px-5 py-4 border-b border-white/10 bg-white/5">
        <div class="text-xs text-white/50 mb-1">Selamat datang,</div>
        <div class="font-semibold text-sm truncate"><?= htmlspecialchars($_SESSION['student_name'] ?? 'Mahasiswa') ?></div>
        <?php if (!empty($applicant['registration_number'])): ?>
        <div class="text-xs text-gold-400 mt-0.5"><?= htmlspecialchars($applicant['registration_number']) ?></div>
        <?php endif; ?>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 p-4 space-y-1">
        <?php
        $status = $applicant['status'] ?? 'registered';
        $step = getStepNumber($status);
        
        $menu_items = [
            ['id'=>'dashboard',    'icon'=>'🏠', 'label'=>'Dashboard',       'url'=>'/admissions/dashboard.php',     'min_step'=>1],
            ['id'=>'documents',    'icon'=>'📄', 'label'=>'Upload Dokumen',  'url'=>'/admissions/documents.php',     'min_step'=>1],
            ['id'=>'results',      'icon'=>'🎯', 'label'=>'Pengumuman',      'url'=>'/admissions/results.php',       'min_step'=>3],
            ['id'=>'reenrollment', 'icon'=>'💳', 'label'=>'Daftar Ulang',    'url'=>'/admissions/reenrollment.php',  'min_step'=>4],
            ['id'=>'ospek',        'icon'=>'🎓', 'label'=>'OSPEK',           'url'=>'/admissions/ospek.php',         'min_step'=>5],
        ];

        foreach ($menu_items as $item):
            $is_active  = ($active_nav ?? '') === $item['id'];
            $is_locked  = $step < $item['min_step'] && !in_array($status, ['accepted','enrolled','ospek_registered','completed']);
            
            // Special unlock logic
            if ($item['id'] === 'results' && in_array($status, ['accepted','rejected','enrolled','ospek_registered','completed'])) $is_locked = false;
            if ($item['id'] === 'reenrollment' && in_array($status, ['enrolled','ospek_registered','completed'])) $is_locked = false;
            if ($item['id'] === 'ospek' && in_array($status, ['ospek_registered','completed'])) $is_locked = false;
            if ($item['id'] === 'documents' || $item['id'] === 'dashboard') $is_locked = false;
            
            $cls = $is_active ? 'nav-link active' : 'nav-link text-white/70';
            if ($is_locked) $cls = 'flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-white/30 cursor-not-allowed';
        ?>
        <a href="<?= $is_locked ? '#' : $item['url'] ?>" class="<?= $cls ?>">
            <span class="text-base"><?= $item['icon'] ?></span>
            <span><?= $item['label'] ?></span>
            <?php if ($is_locked): ?>
            <span class="ml-auto text-[10px] bg-white/10 px-1.5 py-0.5 rounded">🔒</span>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </nav>

    <!-- Progress Tracker -->
    <div class="p-4 border-t border-white/10 bg-white/5">
        <div class="text-xs text-white/50 mb-3 font-semibold uppercase tracking-wider">Progress Pendaftaran</div>
        <?php
        $steps = [
            ['label'=>'Registrasi',  'step'=>1],
            ['label'=>'Seleksi Berkas', 'step'=>2],
            ['label'=>'Pengumuman',  'step'=>3],
            ['label'=>'Daftar Ulang','step'=>4],
            ['label'=>'OSPEK',       'step'=>5],
        ];
        foreach ($steps as $i => $s):
            $done   = $step > $s['step'];
            $active = $step === $s['step'];
        ?>
        <div class="flex items-center gap-2 mb-2">
            <div class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold flex-shrink-0 <?= $done ? 'bg-green-400 text-white' : ($active ? 'bg-gold text-navy-800' : 'bg-white/10 text-white/30') ?>">
                <?= $done ? '✓' : $s['step'] ?>
            </div>
            <div class="text-xs <?= ($done || $active) ? 'text-white' : 'text-white/30' ?>"><?= $s['label'] ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Logout -->
    <div class="p-4 border-t border-white/10">
        <a href="/admissions/logout.php" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-white/60 hover:text-white hover:bg-white/10 transition-all">
            <span>🚪</span> Keluar
        </a>
    </div>
</div>