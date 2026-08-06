<?php
$canEdit = can('edit', 'dokumentasi');
$canDelete = can('delete', 'dokumentasi');
?>

<div class="animate-fade-in-up max-w-5xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900"><?= e($dokumentasi['nama_kegiatan']) ?></h1>
            <div class="flex flex-wrap items-center gap-3 mt-1.5 text-sm text-gray-500">
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                    <?= e(format_date($dokumentasi['tanggal'])) ?>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="image" class="w-4 h-4"></i>
                    <?= count($fotos) ?> foto
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="video" class="w-4 h-4"></i>
                    <?= count($videos) ?> video
                </span>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= base_url('dokumentasi') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Kembali</a>
            <?php if ($canEdit): ?>
                <a href="<?= base_url('dokumentasi/edit/' . $dokumentasi['id']) ?>" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">Kelola</a>
            <?php endif; ?>
            <?php if ($canDelete): ?>
                <form method="POST" action="<?= base_url('dokumentasi/delete/' . $dokumentasi['id']) ?>" data-confirm="Dokumentasi <?= e($dokumentasi['nama_kegiatan']) ?> beserta semua fotonya akan dihapus.">
                    <?= csrf_field() ?>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        Hapus
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($dokumentasi['deskripsi'])): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6 mb-5">
            <h2 class="font-semibold text-gray-800 mb-2 flex items-center gap-2">
                <i data-lucide="align-left" class="w-4 h-4 text-red-600"></i>
                Deskripsi
            </h2>
            <p class="text-gray-600 leading-relaxed"><?= nl2br(e($dokumentasi['deskripsi'])) ?></p>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6 mb-5">
        <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="image" class="w-4 h-4 text-red-600"></i>
            Foto Kegiatan
            <span class="badge bg-gray-100 text-gray-600"><?= count($fotos) ?></span>
        </h2>
        <?php if ($fotos): ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                <?php foreach ($fotos as $f): ?>
                    <a href="<?= e(upload_url('dokumentasi', $f['file'])) ?>" data-lightbox="galeri" class="group relative rounded-xl overflow-hidden border border-gray-100 bg-gray-50 aspect-square block">
                        <img src="<?= e(upload_url('dokumentasi', $f['file'])) ?>" alt="foto kegiatan" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-sm text-gray-400 text-center py-8">Belum ada foto.</p>
        <?php endif; ?>
    </div>

    <?php if ($videos): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
            <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="video" class="w-4 h-4 text-red-600"></i>
                Video Kegiatan
                <span class="badge bg-gray-100 text-gray-600"><?= count($videos) ?></span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <?php foreach ($videos as $vid): ?>
                    <?php $embed = DokumentasiVideo::embedUrl($vid['link']); ?>
                    <div class="rounded-xl overflow-hidden border border-gray-100 bg-black aspect-video">
                        <?php if ($embed): ?>
                            <iframe src="<?= e($embed) ?>" title="<?= e($vid['judul'] ?: 'Video') ?>" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        <?php else: ?>
                            <div class="w-full h-full flex flex-col items-center justify-center gap-3 text-gray-300 p-4">
                                <i data-lucide="link-2" class="w-8 h-8"></i>
                                <a href="<?= e($vid['link']) ?>" target="_blank" rel="noopener" class="text-xs text-red-400 hover:underline truncate max-w-full"><?= e($vid['link']) ?></a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
