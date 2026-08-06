<?php
$errors = form_errors() ?: [];
$aktifId = null;
foreach ($periodeList as $p) { if ($p['status'] === 'Aktif') $aktifId = (int)$p['id']; }
?>

<div class="animate-fade-in-up max-w-4xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Periode Kepengurusan</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola periode kepengurusan OSIS.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Menu Pengaturan</p>
                <nav class="space-y-1">
                    <a href="<?= base_url('pengaturan/profil') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        <i data-lucide="building-2" class="w-4 h-4"></i> Profil Sekolah
                    </a>
                    <a href="<?= base_url('pengaturan/periode') ?>" class="flex items-center gap-3 rounded-xl bg-red-50 text-red-700 px-3 py-2.5 text-sm font-semibold">
                        <i data-lucide="calendar-range" class="w-4 h-4"></i> Periode Kepengurusan
                    </a>
                    <a href="<?= base_url('pengaturan/surat') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        <i data-lucide="file-text" class="w-4 h-4"></i> Format Nomor Surat
                    </a>
                    <a href="<?= base_url('pengaturan/backup') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        <i data-lucide="database-backup" class="w-4 h-4"></i> Backup Database
                    </a>
                </nav>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-5">
            <form method="POST" action="<?= base_url('pengaturan/periode/store') ?>" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                <?= csrf_field() ?>
                <h2 class="font-semibold text-gray-800 mb-4">Tambah Periode</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <?php
                    echo partial('partials/form_input', ['name' => 'nama', 'value' => old('nama'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Contoh: Periode 2025/2026', 'icon' => 'tag']);
                    echo partial('partials/form_input', ['name' => 'tahun_awal', 'value' => old('tahun_awal', date('Y')), 'errors' => $errors, 'required' => true, 'type' => 'number', 'min' => 2000, 'max' => 2100]);
                    echo partial('partials/form_input', ['name' => 'tahun_akhir', 'value' => old('tahun_akhir', date('Y') + 1), 'errors' => $errors, 'required' => true, 'type' => 'number', 'min' => 2000, 'max' => 2100]);
                    ?>
                </div>
                <div class="flex items-center justify-between mt-4">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="set_aktif" value="1" class="w-4 h-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                        Jadikan periode aktif
                    </label>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">Tambah Periode</button>
                </div>
            </form>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="font-semibold text-gray-800">Daftar Periode</h2>
                </div>
                <?php if (empty($periodeList)): ?>
                    <p class="text-sm text-gray-400 text-center py-10">Belum ada periode.</p>
                <?php else: ?>
                    <ul class="divide-y divide-gray-50">
                        <?php foreach ($periodeList as $p): ?>
                            <li class="px-5 py-4">
                                <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                                    <form method="POST" action="<?= base_url('pengaturan/periode/update/' . $p['id']) ?>" class="flex-1 flex flex-col sm:flex-row sm:items-center gap-2">
                                        <?= csrf_field() ?>
                                        <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                                            <input type="text" name="nama" value="<?= e($p['nama']) ?>" required class="rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                                            <input type="number" name="tahun_awal" value="<?= (int)$p['tahun_awal'] ?>" required class="rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                                            <input type="number" name="tahun_akhir" value="<?= (int)$p['tahun_akhir'] ?>" required class="rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                                        </div>
                                        <span class="badge <?= e(badge_color($p['status'])) ?> shrink-0"><?= e($p['status']) ?></span>
                                        <?php if ($p['status'] !== 'Aktif'): ?>
                                            <label class="inline-flex items-center gap-1.5 text-xs text-gray-500 cursor-pointer shrink-0" title="Jadikan aktif">
                                                <input type="checkbox" name="set_aktif" value="1" class="w-3.5 h-3.5 rounded border-gray-300 text-red-600 focus:ring-red-500">
                                                Aktifkan
                                            </label>
                                        <?php endif; ?>
                                        <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition shrink-0" title="Simpan">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
                                        </button>
                                    </form>
                                    <?php if ($p['status'] !== 'Aktif'): ?>
                                        <form method="POST" action="<?= base_url('pengaturan/periode/delete/' . $p['id']) ?>" data-confirm="Periode <?= e($p['nama']) ?> akan dihapus." class="shrink-0">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
