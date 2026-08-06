<?php
$canCreate = can('create', 'proposal');
$canEdit = can('edit', 'proposal');
$canDelete = can('delete', 'proposal');
?>

<div class="animate-fade-in-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Proposal & LPJ</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola proposal dan laporan pertanggungjawaban kegiatan.</p>
        </div>
        <?php if ($canCreate): ?>
            <a href="<?= base_url('proposal/create') ?>" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Dokumen
            </a>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
        <div class="p-4 sm:p-5 border-b border-gray-100">
            <form method="GET" action="<?= base_url('proposal') ?>" class="flex flex-col md:flex-row gap-3">
                <div class="relative flex-1 min-w-[200px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="search" value="<?= e($search) ?>" placeholder="Cari nama kegiatan..." class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-4 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                </div>
                <select name="jenis" class="rounded-xl border border-gray-200 bg-gray-50 py-2.5 px-3.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                    <option value="">Semua Jenis</option>
                    <option value="Proposal" <?= $jenis === 'Proposal' ? 'selected' : '' ?>>Proposal</option>
                    <option value="LPJ" <?= $jenis === 'LPJ' ? 'selected' : '' ?>>LPJ</option>
                </select>
                <select name="status" class="rounded-xl border border-gray-200 bg-gray-50 py-2.5 px-3.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                    <option value="">Semua Status</option>
                    <?php foreach (daftar_status_dokumen() as $s): ?>
                        <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 transition">Cari</button>
                <?php if ($search !== '' || $jenis !== '' || $status !== ''): ?>
                    <a href="<?= base_url('proposal') ?>" class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="overflow-x-auto dosis-scrollbar">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase tracking-wider text-gray-500 bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama Kegiatan</th>
                        <th class="px-5 py-3.5 font-semibold hidden sm:table-cell">Jenis</th>
                        <th class="px-5 py-3.5 font-semibold hidden md:table-cell">Status</th>
                        <th class="px-5 py-3.5 font-semibold hidden lg:table-cell">File</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 table-hover">
                    <?php if (empty($pagination['items'])): ?>
                        <tr><td colspan="5">
                            <?= partial('partials/empty_state', ['message' => 'Tidak ada dokumen', 'icon' => 'file-text', 'actionUrl' => $canCreate ? 'proposal/create' : null]) ?>
                        </td></tr>
                    <?php else: ?>
                        <?php foreach ($pagination['items'] as $d): ?>
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="px-5 py-3.5 font-semibold text-gray-800"><?= e($d['nama_kegiatan']) ?></td>
                                <td class="px-5 py-3.5 hidden sm:table-cell">
                                    <span class="badge <?= $d['jenis'] === 'Proposal' ? 'bg-blue-50 text-blue-700 ring-1 ring-blue-200' : 'bg-violet-50 text-violet-700 ring-1 ring-violet-200' ?>"><?= e($d['jenis']) ?></span>
                                </td>
                                <td class="px-5 py-3.5 hidden md:table-cell">
                                    <span class="badge <?= e(badge_color($d['status'])) ?>"><?= e($d['status']) ?></span>
                                </td>
                                <td class="px-5 py-3.5 hidden lg:table-cell">
                                    <?php if ($d['file']): ?>
                                        <a href="<?= base_url('proposal/unduh/' . $d['id']) ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 hover:underline">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                            <?= e(truncate($d['file'], 24)) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-300 text-xs">Tidak ada file</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-1">
                                        <?php if ($canEdit): ?>
                                            <a href="<?= base_url('proposal/edit/' . $d['id']) ?>" class="p-2 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <form method="POST" action="<?= base_url('proposal/delete/' . $d['id']) ?>" data-confirm="Dokumen <?= e($d['nama_kegiatan']) ?> akan dihapus.">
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
