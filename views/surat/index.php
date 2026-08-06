<?php
$canCreate = can('create', 'surat');
$canEdit = can('edit', 'surat');
$canDelete = can('delete', 'surat');
$jenisLabel = $jenis === 'masuk' ? 'Surat Masuk' : ($jenis === 'keluar' ? 'Surat Keluar' : null);
?>

<div class="animate-fade-in-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Surat Menyurat</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola surat masuk & surat keluar OSIS.</p>
        </div>
        <?php if ($canCreate): ?>
            <a href="<?= base_url('surat/create') ?>" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Surat
            </a>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
        <div class="p-4 sm:p-5 border-b border-gray-100 space-y-3">
            <div class="inline-flex items-center gap-1 rounded-xl bg-gray-100 p-1">
                <a href="<?= base_url('surat') ?>" class="px-4 py-1.5 text-sm font-semibold rounded-lg transition <?= $jenis === '' ? 'bg-white text-red-600 shadow-sm' : 'text-gray-500 hover:text-gray-800' ?>">Semua</a>
                <a href="<?= base_url('surat/masuk') ?>" class="px-4 py-1.5 text-sm font-semibold rounded-lg transition <?= $jenis === 'masuk' ? 'bg-white text-red-600 shadow-sm' : 'text-gray-500 hover:text-gray-800' ?>">Masuk</a>
                <a href="<?= base_url('surat/keluar') ?>" class="px-4 py-1.5 text-sm font-semibold rounded-lg transition <?= $jenis === 'keluar' ? 'bg-white text-red-600 shadow-sm' : 'text-gray-500 hover:text-gray-800' ?>">Keluar</a>
            </div>

            <form method="GET" action="<?= base_url('surat') ?>" class="flex flex-col md:flex-row gap-3">
                <div class="relative flex-1 min-w-[200px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="search" value="<?= e($search) ?>" placeholder="Cari nomor surat, perihal, asal/tujuan..." class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-4 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                </div>
                <?php if ($jenis): ?>
                    <input type="hidden" name="jenis" value="<?= e($jenis) ?>">
                <?php endif; ?>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 transition">Cari</button>
                <?php if ($search !== ''): ?>
                    <a href="<?= base_url('surat' . ($jenis ? '?jenis=' . $jenis : '')) ?>" class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="overflow-x-auto dosis-scrollbar">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase tracking-wider text-gray-500 bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">No. Surat</th>
                        <th class="px-5 py-3.5 font-semibold hidden sm:table-cell">Perihal</th>
                        <th class="px-5 py-3.5 font-semibold hidden md:table-cell">Tanggal</th>
                        <th class="px-5 py-3.5 font-semibold hidden lg:table-cell">Jenis</th>
                        <th class="px-5 py-3.5 font-semibold hidden xl:table-cell">File</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 table-hover">
                    <?php if (empty($pagination['items'])): ?>
                        <tr><td colspan="6">
                            <?= partial('partials/empty_state', ['message' => 'Tidak ada surat', 'icon' => 'mail', 'actionUrl' => $canCreate ? 'surat/create' : null]) ?>
                        </td></tr>
                    <?php else: ?>
                        <?php foreach ($pagination['items'] as $s): ?>
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="px-5 py-3.5 font-medium text-gray-800"><?= e($s['nomor_surat']) ?></td>
                                <td class="px-5 py-3.5 hidden sm:table-cell text-gray-600">
                                    <p class="truncate max-w-[220px]"><?= e($s['perihal']) ?></p>
                                    <p class="text-xs text-gray-400 mt-0.5 truncate max-w-[220px]"><?= e($s['asal_tujuan'] ?: '-') ?></p>
                                </td>
                                <td class="px-5 py-3.5 hidden md:table-cell text-gray-500 whitespace-nowrap"><?= e(format_date($s['tanggal'])) ?></td>
                                <td class="px-5 py-3.5 hidden lg:table-cell">
                                    <span class="badge <?= e(badge_color($s['jenis'] === 'masuk' ? 'Masuk' : 'Keluar')) ?>"><?= $s['jenis'] === 'masuk' ? 'Surat Masuk' : 'Surat Keluar' ?></span>
                                </td>
                                <td class="px-5 py-3.5 hidden xl:table-cell">
                                    <?php if ($s['file']): ?>
                                        <a href="<?= base_url('surat/unduh/' . $s['id']) ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 hover:underline">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                            <?= e(truncate($s['file'], 20)) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-300 text-xs">Tidak ada file</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-1">
                                        <?php if ($canEdit): ?>
                                            <a href="<?= base_url('surat/edit/' . $s['id']) ?>" class="p-2 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <form method="POST" action="<?= base_url('surat/delete/' . $s['id']) ?>" data-confirm="Surat <?= e($s['nomor_surat']) ?> akan dihapus.">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition" title="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="px-4 sm:px-5 py-4 border-t border-gray-100">
            <?= partial('partials/pagination', ['pagination' => $pagination]) ?>
        </div>
    </div>
</div>
