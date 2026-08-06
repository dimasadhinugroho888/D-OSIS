<?php
/**
 * Daftar Anggota OSIS.
 */
$canCreate = can('create', 'anggota');
$canEdit = can('edit', 'anggota');
$canDelete = can('delete', 'anggota');

$qs = http_build_query(array_filter([
    'search' => $search ?: null,
    'status' => $status ?: null,
    'divisi' => $divisi ?: null,
]));
?>

<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Data Anggota</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola data anggota OSIS periode aktif.</p>
        </div>
        <?php if ($canCreate): ?>
            <a href="<?= base_url('anggota/create') ?>" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 active:bg-red-800 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Anggota
            </a>
        <?php endif; ?>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
        <!-- Toolbar -->
        <div class="p-4 sm:p-5 border-b border-gray-100 flex flex-col lg:flex-row gap-3">
            <form method="GET" action="<?= base_url('anggota') ?>" class="flex flex-col md:flex-row gap-3 flex-1">
                <div class="relative flex-1 min-w-[200px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="search" value="<?= e($search) ?>" placeholder="Cari NIS, nama, kelas, divisi..." class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-4 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                </div>
                <select name="status" class="rounded-xl border border-gray-200 bg-gray-50 py-2.5 px-3.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                    <option value="">Semua Status</option>
                    <option value="Aktif" <?= $status === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Nonaktif" <?= $status === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
                <select name="divisi" class="rounded-xl border border-gray-200 bg-gray-50 py-2.5 px-3.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition max-w-full">
                    <option value="">Semua Divisi</option>
                    <?php foreach ($divisiList as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $divisi === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 transition">
                    Cari
                </button>
                <?php if ($search !== '' || $status !== '' || $divisi !== ''): ?>
                    <a href="<?= base_url('anggota') ?>" class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto dosis-scrollbar">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase tracking-wider text-gray-500 bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Anggota</th>
                        <th class="px-5 py-3.5 font-semibold">NIS</th>
                        <th class="px-5 py-3.5 font-semibold hidden md:table-cell">Kelas</th>
                        <th class="px-5 py-3.5 font-semibold hidden lg:table-cell">Jabatan</th>
                        <th class="px-5 py-3.5 font-semibold hidden xl:table-cell">Divisi</th>
                        <th class="px-5 py-3.5 font-semibold hidden sm:table-cell">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 table-hover">
                    <?php if (empty($pagination['items'])): ?>
                        <tr>
                            <td colspan="7">
                                <?= partial('partials/empty_state', [
                                    'message' => 'Tidak ada data anggota ditemukan',
                                    'icon' => 'users',
                                    'actionUrl' => $canCreate ? 'anggota/create' : null,
                                ]) ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pagination['items'] as $a): ?>
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="px-5 py-3.5">
                                    <a href="<?= base_url('anggota/' . $a['id']) ?>" class="flex items-center gap-3 group">
                                        <div class="w-10 h-10 rounded-full overflow-hidden shrink-0 bg-red-50 flex items-center justify-center">
                                            <?php if ($a['foto']): ?>
                                                <img src="<?= e(upload_url('anggota', $a['foto'])) ?>" alt="<?= e($a['nama']) ?>" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <span class="text-sm font-bold text-red-600"><?= e(strtoupper(substr($a['nama'], 0, 1))) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-gray-800 group-hover:text-red-600 transition truncate"><?= e($a['nama']) ?></p>
                                            <p class="text-xs text-gray-400 truncate"><?= e($a['email'] ?? '-') ?></p>
                                        </div>
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 text-gray-600"><?= e($a['nis']) ?></td>
                                <td class="px-5 py-3.5 text-gray-600 hidden md:table-cell"><?= e($a['kelas'] ?? '-') ?></td>
                                <td class="px-5 py-3.5 hidden lg:table-cell">
                                    <span class="badge bg-gray-100 text-gray-700"><?= e($a['jabatan'] ?? 'Anggota') ?></span>
                                </td>
                                <td class="px-5 py-3.5 hidden xl:table-cell text-gray-600"><?= e($a['divisi'] ? daftar_divisi()[$a['divisi']] ?? $a['divisi'] : '-') ?></td>
                                <td class="px-5 py-3.5 hidden sm:table-cell">
                                    <span class="badge <?= e(badge_color($a['status'])) ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $a['status'] === 'Aktif' ? 'bg-emerald-500' : 'bg-gray-400' ?>"></span>
                                        <?= e($a['status']) ?>
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="<?= base_url('anggota/' . $a['id']) ?>" class="p-2 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition" title="Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </a>
                                        <?php if ($canEdit): ?>
                                            <a href="<?= base_url('anggota/edit/' . $a['id']) ?>" class="p-2 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <form method="POST" action="<?= base_url('anggota/delete/' . $a['id']) ?>" data-confirm="Anggota <?= e($a['nama']) ?> akan dihapus.">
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

        <!-- Pagination -->
        <div class="px-4 sm:px-5 py-4 border-t border-gray-100">
            <?= partial('partials/pagination', ['pagination' => $pagination]) ?>
        </div>
    </div>
</div>
