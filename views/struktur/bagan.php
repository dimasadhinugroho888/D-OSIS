<?php ?>

<div class="animate-fade-in-up max-w-5xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Bagan Struktur Organisasi</h1>
            <p class="text-sm text-gray-500 mt-0.5"><?= e(settings('nama_osis', 'OSIS')) ?> <?= e(settings('nama_sekolah', '')) ?></p>
        </div>
        <a href="<?= base_url('struktur') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Kembali</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <?php
        $roles = ['Ketua' => 'Ketua', 'Wakil Ketua' => 'Wakil Ketua', 'Sekretaris' => 'Sekretaris', 'Bendahara' => 'Bendahara'];
        foreach ($roles as $key => $role):
        ?>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center">
                <div class="flex justify-center mb-3">
                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-red-500 to-rose-600 text-white flex items-center justify-center text-xl font-bold shadow-md">
                        <?php if ($grouped[$key]): ?>
                            <?= e(strtoupper(mb_substr($grouped[$key]['nama'], 0, 1))) ?>
                        <?php else: ?>
                            <i data-lucide="user" class="w-6 h-6"></i>
                        <?php endif; ?>
                    </div>
                </div>
                <span class="badge bg-red-600 text-white mb-2"><?= e($role) ?></span>
                <p class="font-bold text-gray-800 mt-1"><?= $grouped[$key] ? e($grouped[$key]['nama']) : '<span class="text-gray-300 font-normal text-sm">Belum diisi</span>' ?></p>
                <?php if ($grouped[$key]): ?>
                    <p class="text-xs text-gray-400 mt-0.5"><?= e($grouped[$key]['kelas'] ?? '') ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="text-center mb-6">
            <span class="inline-flex items-center gap-2 badge bg-gray-100 text-gray-600 text-sm px-4 py-1.5">
                <i data-lucide="users" class="w-4 h-4"></i>
                Koordinator Seksi
            </span>
        </div>
        <?php if ($grouped['Seksi']): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($grouped['Seksi'] as $p): ?>
                    <div class="rounded-2xl border border-gray-100 bg-gray-50 p-4 flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-base font-bold shrink-0">
                            <?= e(strtoupper(mb_substr($p['nama'], 0, 1))) ?>
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-gray-800 text-sm truncate"><?= e($p['nama']) ?></p>
                            <p class="text-xs text-gray-400 truncate"><?= e($p['divisi'] ?: $p['kelas'] ?: '-') ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-sm text-gray-400 text-center py-8">Belum ada koordinator seksi yang ditentukan.</p>
        <?php endif; ?>
    </div>
</div>
