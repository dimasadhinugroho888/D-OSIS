<?php
$user = auth();
$dateNow = date('l, d F Y');
$rekap = $rekapKeuangan ?? [];
$months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
?>

<!-- Banner Selamat Datang -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-red-600 to-red-500 text-white p-6 sm:p-8 mb-6">
    <div class="absolute -top-16 -right-16 w-64 h-64 bg-white/10 rounded-full"></div>
    <div class="absolute top-6 right-24 w-20 h-20 bg-white/5 rounded-full"></div>
    <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-sm text-red-100"><?= e($dateNow) ?></p>
            <h1 class="text-xl sm:text-2xl font-bold mt-1">Halo, <?= e(explode(' ', $user['nama'])[0]) ?>! 👋</h1>
            <p class="text-red-100 text-sm mt-1">Selamat datang kembali di dashboard <?= e(APP_NAME) ?>.</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="bg-white/15 backdrop-blur-sm rounded-xl px-4 py-3 text-center">
                <p class="text-[10px] uppercase tracking-wider text-red-100">Periode</p>
                <p class="font-semibold text-sm"><?= e($periodeAktif['nama'] ?? 'Belum diatur') ?></p>
            </div>
            <div class="bg-white/15 backdrop-blur-sm rounded-xl px-4 py-3 text-center">
                <p class="text-[10px] uppercase tracking-wider text-red-100">Rata-rata Progress</p>
                <p class="font-semibold text-sm"><?= e($progressRata) ?>%</p>
            </div>
        </div>
    </div>
</div>

<!-- Kartu Statistik -->
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
    <?php
    echo partial('partials/stat_card', ['icon' => 'users', 'label' => 'Total Anggota', 'value' => $totalAnggota, 'color' => '#DC2626', 'href' => 'anggota']);
    echo partial('partials/stat_card', ['icon' => 'clipboard-list', 'label' => 'Program Kerja', 'value' => $totalProgram, 'color' => '#2563EB', 'href' => 'program']);
    echo partial('partials/stat_card', ['icon' => 'calendar-days', 'label' => 'Agenda', 'value' => $totalAgenda, 'color' => '#D97706', 'href' => 'agenda']);
    echo partial('partials/stat_card', ['icon' => 'box', 'label' => 'Inventaris', 'value' => $totalInventaris, 'color' => '#059669', 'href' => 'inventaris']);
    echo partial('partials/stat_card', ['icon' => 'mail', 'label' => 'Surat', 'value' => $totalSurat, 'color' => '#7C3AED', 'href' => 'surat']);
    echo partial('partials/stat_card', ['icon' => 'megaphone', 'label' => 'Pengumuman', 'value' => $totalPengumuman, 'color' => '#DB2777', 'href' => 'pengumuman']);
    ?>
</div>

<!-- Ringkasan Keuangan -->
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-gray-500">Total Pemasukan</p>
                <p class="text-base sm:text-lg font-bold text-gray-900 truncate"><?= e(format_rupiah($totalMasuk)) ?></p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-gray-500">Total Pengeluaran</p>
                <p class="text-base sm:text-lg font-bold text-gray-900 truncate"><?= e(format_rupiah($totalKeluar)) ?></p>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-br from-red-600 to-red-500 rounded-2xl shadow-sm p-4 sm:p-5 text-white">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-red-100">Saldo Kas</p>
                <p class="text-base sm:text-lg font-bold truncate"><?= e(format_rupiah($saldo)) ?></p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Agenda Terdekat -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i data-lucide="calendar-days" class="w-4.5 h-4.5 text-red-600"></i>
                Agenda Terdekat
            </h3>
            <a href="<?= base_url('agenda') ?>" class="text-xs font-semibold text-red-600 hover:text-red-700">Semua</a>
        </div>
        <div class="divide-y divide-gray-50">
            <?php if (empty($agendaTerdekat)): ?>
                <div class="px-5 py-8 text-center text-sm text-gray-400">Belum ada agenda.</div>
            <?php else: ?>
                <?php foreach (array_slice($agendaTerdekat, 0, 4) as $agenda): ?>
                    <div class="flex items-center gap-4 px-5 py-3.5 hover:bg-gray-50 transition">
                        <div class="w-11 h-11 rounded-xl bg-red-50 flex flex-col items-center justify-center shrink-0">
                            <span class="text-xs font-bold text-red-600 leading-none"><?= e(date('j', strtotime($agenda['tanggal']))) ?></span>
                            <span class="text-[9px] uppercase text-gray-500 mt-0.5"><?= e(strtoupper(substr(format_day($agenda['tanggal']), 0, 3))) ?></span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-gray-800 truncate"><?= e($agenda['nama_agenda']) ?></p>
                            <p class="text-xs text-gray-400 flex items-center gap-1 mt-0.5">
                                <i data-lucide="clock" class="w-3 h-3"></i>
                                <?= e($agenda['jam'] ? date('H:i', strtotime($agenda['jam'])) : '-') ?> &middot; <?= e(truncate($agenda['lokasi'] ?? '-', 24)) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Program Kerja Terbaru -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i data-lucide="clipboard-list" class="w-4.5 h-4.5 text-blue-600"></i>
                Program Kerja
            </h3>
            <a href="<?= base_url('program') ?>" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Semua</a>
        </div>
        <div class="divide-y divide-gray-50">
            <?php if (empty($programTerbaru)): ?>
                <div class="px-5 py-8 text-center text-sm text-gray-400">Belum ada program kerja.</div>
            <?php else: ?>
                <?php foreach (array_slice($programTerbaru, 0, 4) as $prog): ?>
                    <div class="px-5 py-3.5 hover:bg-gray-50 transition">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-semibold text-gray-800 truncate"><?= e($prog['nama_program']) ?></p>
                            <span class="badge <?= e(badge_color($prog['status'])) ?>"><?= e($prog['status']) ?></span>
                        </div>
                        <div class="flex items-center gap-3 mt-2">
                            <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full <?= $prog['progress'] == 100 ? 'bg-emerald-500' : 'bg-red-600' ?>" style="width: <?= (int)$prog['progress'] ?>%"></div>
                            </div>
                            <span class="text-xs font-semibold text-gray-500"><?= (int)$prog['progress'] ?>%</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Pengumuman Terbaru -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i data-lucide="megaphone" class="w-4.5 h-4.5 text-amber-500"></i>
                Pengumuman
            </h3>
            <a href="<?= base_url('pengumuman') ?>" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Semua</a>
        </div>
        <div class="divide-y divide-gray-50">
            <?php if (empty($pengumumanTerbaru)): ?>
                <div class="px-5 py-8 text-center text-sm text-gray-400">Belum ada pengumuman.</div>
            <?php else: ?>
                <?php foreach ($pengumumanTerbaru as $peng): ?>
                    <div class="px-5 py-3.5 hover:bg-gray-50 transition">
                        <p class="text-sm font-semibold text-gray-800 line-clamp-1"><?= e($peng['judul']) ?></p>
                        <p class="text-xs text-gray-500 mt-0.5 line-clamp-1"><?= e(truncate(strip_tags($peng['isi']), 70)) ?></p>
                        <p class="text-[11px] text-gray-400 mt-1"><?= e(format_date($peng['tanggal_publikasi'], true)) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Grafik Rekap Keuangan -->
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mt-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
            <i data-lucide="bar-chart-3" class="w-4.5 h-4.5 text-red-600"></i>
            Rekap Keuangan <?= date('Y') ?>
        </h3>
        <a href="<?= base_url('keuangan/laporan') ?>" class="text-xs font-semibold text-red-600 hover:text-red-700">Laporan Lengkap</a>
    </div>

    <?php $max = 0; foreach ($rekap as $r) { $max = max($max, $r['masuk'], $r['keluar']); } $max = $max ?: 1; ?>

    <div class="flex items-end gap-2 sm:gap-3 h-40">
        <?php foreach ($months as $i => $name): ?>
            <?php
            $row = null;
            foreach ($rekap as $r) { if ((int)$r['bulan'] === $i + 1) { $row = $r; break; } }
            $masuk = $row ? (float)$row['masuk'] : 0;
            $keluar = $row ? (float)$row['keluar'] : 0;
            $mH = round(($masuk / $max) * 100);
            $kH = round(($keluar / $max) * 100);
            ?>
            <div class="flex-1 flex flex-col items-center gap-1 min-w-0">
                <div class="flex items-end gap-1 w-full justify-center" title="<?= e($name) ?>: Masuk <?= e(format_rupiah($masuk)) ?> / Keluar <?= e(format_rupiah($keluar)) ?>">
                    <div class="w-2.5 sm:w-3.5 bg-emerald-500 rounded-t transition-all duration-500" style="height: <?= max($mH, 2) ?>%;"></div>
                    <div class="w-2.5 sm:w-3.5 bg-red-600 rounded-t transition-all duration-500" style="height: <?= max($kH, 2) ?>%;"></div>
                </div>
                <span class="text-[9px] sm:text-[10px] text-gray-400 font-medium"><?= e(substr($name, 0, 3)) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="flex items-center gap-4 mt-3 text-xs text-gray-500">
        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span> Pemasukan</span>
        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-red-600"></span> Pengeluaran</span>
    </div>
</div>
