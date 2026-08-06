<?php
$canCreate = can('create', 'dokumentasi');
$canEdit = can('edit', 'dokumentasi');
$canDelete = can('delete', 'dokumentasi');
?>

<div class="animate-fade-in-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Dokumentasi</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kumpulan dokumentasi foto & video kegiatan.</p>
        </div>
        <?php if ($canCreate): ?>
            <a href="<?= base_url('dokumentasi/create') ?>" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Dokumentasi
            </a>
        <?php endif; ?>
    </div>

    <div class="flex items-center justify-between mb-5">
        <form method="GET" action="<?= base_url('dokumentasi') ?>" class="relative w-full max-w-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" name="search" value="<?= e($search) ?>" placeholder="Cari nama kegiatan..." class="w-full rounded-xl border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
        </form>
        <span class="text-sm text-gray-500 ml-4"><?= e($pagination['total']) ?> dokumentasi</span>
    </div>

    <?php if (empty($pagination['items'])): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
            <?= partial('partials/empty_state', ['message' => 'Belum ada dokumentasi', 'icon' => 'camera', 'actionUrl' => $canCreate ? 'dokumentasi/create' : null]) ?>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php foreach ($pagination['items'] as $d): ?>
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                    <a href="<?= base_url('dokumentasi/' . $d['id']) ?>" class="block">
                        <div class="relative h-44 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                            <?php
                            $thumb = (new DokumentasiFoto())->findWhere(['dokumentasi_id' => $d['id']], 'id ASC');
                            ?>
                            <?php if ($thumb): ?>
                                <img src="<?= e(upload_url('dokumentasi', $thumb['file'])) ?>" alt="<?= e($d['nama_kegiatan']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                </div>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                                <span class="text-white text-sm font-semibold flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/></svg>
                                    Lihat Detail
                                </span>
                            </div>
                            <span class="absolute top-3 left-3 badge bg-white/90 text-gray-700 shadow-sm">
                                <i data-lucide="calendar" class="w-3 h-3"></i>
                                <?= e(format_date($d['tanggal'])) ?>
                            </span>
                        </div>
                    </a>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 line-clamp-1 group-hover:text-red-600 transition">
                            <a href="<?= base_url('dokumentasi/' . $d['id']) ?>"><?= e($d['nama_kegiatan']) ?></a>
                        </h3>
                        <p class="text-xs text-gray-400 mt-1 line-clamp-2"><?= e($d['deskripsi'] ?? '') ?></p>
                        <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-50">
                            <div class="flex items-center gap-3 text-[11px] text-gray-400">
                                <span class="flex items-center gap-1">
                                    <i data-lucide="image" class="w-3.5 h-3.5"></i>
                                    <?= count((new DokumentasiFoto())->where(['dokumentasi_id' => $d['id']])) ?> foto
                                </span>
                                <span class="flex items-center gap-1">
                                    <i data-lucide="video" class="w-3.5 h-3.5"></i>
                                    <?= count((new DokumentasiVideo())->where(['dokumentasi_id' => $d['id']])) ?> video
                                </span>
                            </div>
                            <?php if ($canEdit): ?>
                                <a href="<?= base_url('dokumentasi/edit/' . $d['id']) ?>" class="p-1.5 rounded-lg text-gray-400 hover:text-emerald-600 hover:bg-emerald-50 transition" title="Kelola">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-6">
            <?= partial('partials/pagination', ['pagination' => $pagination]) ?>
        </div>
    <?php endif; ?>
</div>
