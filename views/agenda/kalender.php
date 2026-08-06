<?php
$canCreate = can('create', 'agenda');
$canEdit = can('edit', 'agenda');

$months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
$firstDow = (int)date('w', strtotime(sprintf('%04d-%02d-01', $tahun, $bulan)));
$today = date('Y-m-d');

$prev = $bulan == 1 ? ['tahun' => $tahun - 1, 'bulan' => 12] : ['tahun' => $tahun, 'bulan' => $bulan - 1];
$next = $bulan == 12 ? ['tahun' => $tahun + 1, 'bulan' => 1] : ['tahun' => $tahun, 'bulan' => $bulan + 1];
$hariNama = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
?>

<div class="animate-fade-in-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Kalender Agenda</h1>
            <p class="text-sm text-gray-500 mt-0.5">Lihat agenda kegiatan dalam tampilan kalender.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= base_url('agenda') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                <i data-lucide="list" class="w-4 h-4"></i> Daftar
            </a>
            <?php if ($canCreate): ?>
                <a href="<?= base_url('agenda/create') ?>" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Tambah
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6">
        <!-- Navigasi Bulan -->
        <div class="flex items-center justify-between mb-5">
            <a href="<?= base_url('agenda/kalender?bulan=' . $prev['bulan'] . '&tahun=' . $prev['tahun']) ?>" class="w-9 h-9 flex items-center justify-center rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <h3 class="text-base sm:text-lg font-bold text-gray-800"><?= e($months[$bulan - 1]) ?> <?= e($tahun) ?></h3>
            <a href="<?= base_url('agenda/kalender?bulan=' . $next['bulan'] . '&tahun=' . $next['tahun']) ?>" class="w-9 h-9 flex items-center justify-center rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>

        <!-- Header Hari -->
        <div class="grid grid-cols-7 gap-1 sm:gap-2 mb-2">
            <?php foreach ($hariNama as $h): ?>
                <div class="text-center text-xs font-semibold text-gray-400 py-2"><?= e($h) ?></div>
            <?php endforeach; ?>
        </div>

        <!-- Grid Tanggal -->
        <div class="grid grid-cols-7 gap-1 sm:gap-2">
            <?php for ($i = 0; $i < $firstDow; $i++): ?>
                <div class="min-h-20 sm:min-h-28 rounded-xl border border-gray-50 bg-gray-50/30"></div>
            <?php endfor; ?>

            <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                <?php
                $dateStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $day);
                $items = $byDate[$dateStr] ?? [];
                $isToday = $dateStr === $today;
                ?>
                <div class="min-h-20 sm:min-h-28 rounded-xl border <?= $isToday ? 'border-red-300 bg-red-50/40 ring-1 ring-red-200' : 'border-gray-100' ?> p-1 sm:p-2 flex flex-col">
                    <span class="text-xs font-semibold <?= $isToday ? 'text-red-600' : 'text-gray-600' ?>"><?= e($day) ?></span>
                    <div class="mt-1 space-y-0.5 flex-1 overflow-y-auto dosis-scrollbar">
                        <?php foreach (array_slice($items, 0, 3) as $item): ?>
                            <?php if ($canEdit): ?>
                                <a href="<?= base_url('agenda/edit/' . $item['id']) ?>" class="block rounded-md bg-red-600/90 hover:bg-red-600 text-white px-1.5 py-0.5 text-[10px] leading-4 truncate transition" title="<?= e($item['nama_agenda']) ?>">
                                    <?= e($item['jam'] ? date('H:i', strtotime($item['jam'])) . ' ' : '') ?><?= e(truncate($item['nama_agenda'], 18)) ?>
                                </a>
                            <?php else: ?>
                                <span class="block rounded-md bg-red-600/90 text-white px-1.5 py-0.5 text-[10px] leading-4 truncate" title="<?= e($item['nama_agenda']) ?>">
                                    <?= e($item['jam'] ? date('H:i', strtotime($item['jam'])) . ' ' : '') ?><?= e(truncate($item['nama_agenda'], 18)) ?>
                                </span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if (count($items) > 3): ?>
                            <span class="block text-[9px] text-gray-400 px-1">+<?= count($items) - 3 ?> lainnya</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</div>
