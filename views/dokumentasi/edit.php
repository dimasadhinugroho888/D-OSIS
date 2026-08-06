<?php
$errors = form_errors() ?: [];
$v = function ($key, $default = '') use ($dokumentasi) {
    return old($key, $dokumentasi[$key] ?? $default);
};
?>

<div class="animate-fade-in-up max-w-3xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Kelola Dokumentasi</h1>
            <p class="text-sm text-gray-500 mt-0.5"><?= e($dokumentasi['nama_kegiatan']) ?> &middot; <?= e(format_date($dokumentasi['tanggal'])) ?></p>
        </div>
        <a href="<?= base_url('dokumentasi/' . $dokumentasi['id']) ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Kembali</a>
    </div>

    <form method="POST" action="<?= base_url('dokumentasi/update/' . $dokumentasi['id']) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6 mb-5">
            <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="info" class="w-4 h-4 text-red-600"></i>
                Informasi Kegiatan
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php
                echo partial('partials/form_input', ['name' => 'nama_kegiatan', 'value' => $v('nama_kegiatan'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Nama kegiatan', 'icon' => 'flag']);
                echo partial('partials/form_input', ['name' => 'tanggal', 'value' => $v('tanggal'), 'errors' => $errors, 'type' => 'date']);
                ?>
                <div class="sm:col-span-2">
                    <?= partial('partials/form_textarea', ['name' => 'deskripsi', 'value' => $v('deskripsi'), 'errors' => $errors, 'placeholder' => 'Deskripsi singkat kegiatan...', 'rows' => 3]) ?>
                </div>
            </div>

            <div class="border-t border-gray-100 mt-5 pt-5">
                <h3 class="font-semibold text-gray-800 mb-1 flex items-center gap-2">
                    <i data-lucide="image" class="w-4 h-4 text-red-600"></i>
                    Tambah Foto Baru <span class="text-xs font-normal text-gray-400">(opsional)</span>
                </h3>
                <label for="fotos" class="w-full flex items-center gap-3 rounded-xl border border-dashed border-gray-300 bg-gray-50 py-2.5 px-4 cursor-pointer hover:bg-gray-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <span class="text-sm text-gray-500">Pilih foto untuk ditambahkan (bisa banyak)</span>
                </label>
                <input type="file" id="fotos" name="fotos[]" multiple accept="image/jpeg,image/png,image/gif,image/webp" class="hidden">
                <?php if (isset($errors['fotos'])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= e(is_array($errors['fotos']) ? implode('; ', $errors['fotos']) : $errors['fotos']) ?></p>
                <?php endif; ?>
            </div>

            <div class="border-t border-gray-100 mt-5 pt-5">
                <h3 class="font-semibold text-gray-800 mb-1 flex items-center gap-2">
                    <i data-lucide="video" class="w-4 h-4 text-red-600"></i>
                    Tambah Video Baru <span class="text-xs font-normal text-gray-400">(opsional)</span>
                </h3>
                <div class="space-y-2 mt-3">
                    <input type="url" name="video_links[]" placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                    <input type="text" name="video_titles[]" placeholder="Judul video (opsional)" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                </div>
            </div>

            <div class="flex justify-end mt-5">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">Simpan Perubahan</button>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6 mb-5">
        <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="image" class="w-4 h-4 text-red-600"></i>
            Foto <?= count($fotos) ?>
        </h2>
        <?php if ($fotos): ?>
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-3">
                <?php foreach ($fotos as $f): ?>
                    <div class="group relative rounded-xl overflow-hidden border border-gray-100 bg-gray-50 aspect-square">
                        <img src="<?= e(upload_url('dokumentasi', $f['file'])) ?>" alt="foto" class="w-full h-full object-cover">
                        <form method="POST" action="<?= base_url('dokumentasi/foto/delete/' . $f['id']) ?>" data-confirm="Hapus foto ini?">
                            <?= csrf_field() ?>
                            <button type="submit" class="absolute inset-0 w-full h-full bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-sm text-gray-400 text-center py-6">Belum ada foto.</p>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
        <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="video" class="w-4 h-4 text-red-600"></i>
            Video <?= count($videos) ?>
        </h2>

        <form method="POST" action="<?= base_url('dokumentasi/video/store') ?>" class="flex flex-col sm:flex-row gap-3 mb-5">
            <?= csrf_field() ?>
            <input type="hidden" name="dokumentasi_id" value="<?= (int)$dokumentasi['id'] ?>">
            <input type="url" name="link" required placeholder="https://www.youtube.com/watch?v=..." class="flex-1 rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 transition">Tambah</button>
        </form>

        <?php if ($videos): ?>
            <ul class="space-y-2">
                <?php foreach ($videos as $vid): ?>
                    <li class="flex items-center gap-3 rounded-xl border border-gray-100 bg-gray-50 px-4 py-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-700 truncate"><?= e($vid['judul'] ?: $vid['link']) ?></p>
                            <?php if ($vid['judul']): ?>
                                <a href="<?= e($vid['link']) ?>" target="_blank" class="text-xs text-gray-400 truncate block hover:text-red-600"><?= e($vid['link']) ?></a>
                            <?php endif; ?>
                            <span class="badge bg-gray-100 text-gray-500 mt-1"><?= e($vid['tipe']) ?></span>
                        </div>
                        <form method="POST" action="<?= base_url('dokumentasi/video/delete/' . $vid['id']) ?>" data-confirm="Hapus link video ini?">
                            <?= csrf_field() ?>
                            <button type="submit" class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="text-sm text-gray-400 text-center py-4">Belum ada video.</p>
        <?php endif; ?>
    </div>
</div>
