<?php
$errors = form_errors() ?: [];
$v = function ($key, $default = '') {
    return old($key, $default);
};
?>

<div class="animate-fade-in-up max-w-3xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Tambah Dokumentasi</h1>
            <p class="text-sm text-gray-500 mt-0.5">Unggah foto & video kegiatan.</p>
        </div>
        <a href="<?= base_url('dokumentasi') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Kembali</a>
    </div>

    <form method="POST" action="<?= base_url('dokumentasi/store') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="space-y-5">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-red-600"></i>
                    Informasi Kegiatan
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php
                    echo partial('partials/form_input', ['name' => 'nama_kegiatan', 'value' => $v('nama_kegiatan'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Nama kegiatan', 'icon' => 'flag']);
                    echo partial('partials/form_input', ['name' => 'tanggal', 'value' => $v('tanggal', date('Y-m-d')), 'errors' => $errors, 'type' => 'date']);
                    ?>
                    <div class="sm:col-span-2">
                        <?= partial('partials/form_textarea', ['name' => 'deskripsi', 'value' => $v('deskripsi'), 'errors' => $errors, 'placeholder' => 'Deskripsi singkat kegiatan...', 'rows' => 3]) ?>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="image" class="w-4 h-4 text-red-600"></i>
                    Foto Kegiatan <span class="text-red-600">*</span>
                </h2>
                <label for="fotos" class="w-full flex flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 py-8 cursor-pointer hover:bg-gray-100 hover:border-red-300 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <span class="text-sm font-medium text-gray-600">Klik untuk memilih foto</span>
                    <span class="text-xs text-gray-400">Bisa pilih banyak sekaligus, format JPG/PNG, maks 2MB per foto</span>
                </label>
                <input type="file" id="fotos" name="fotos[]" multiple accept="image/jpeg,image/png,image/gif,image/webp" class="hidden">
                <div id="fotos-preview" class="grid grid-cols-3 sm:grid-cols-5 gap-3 mt-3"></div>
                <?php if (isset($errors['fotos'])): ?>
                    <p class="mt-1 text-xs text-red-600"><?= e(is_array($errors['fotos']) ? implode('; ', $errors['fotos']) : $errors['fotos']) ?></p>
                <?php endif; ?>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                <h2 class="font-semibold text-gray-800 mb-1 flex items-center gap-2">
                    <i data-lucide="video" class="w-4 h-4 text-red-600"></i>
                    Video Kegiatan <span class="text-xs font-normal text-gray-400">(opsional)</span>
                </h2>
                <p class="text-xs text-gray-400 mb-4">Tempelkan link YouTube / video online.</p>
                <div id="video-list" class="space-y-3">
                    <div class="video-row space-y-2">
                        <input type="url" name="video_links[]" placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                        <input type="text" name="video_titles[]" placeholder="Judul video (opsional)" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                    </div>
                </div>
                <button type="button" id="add-video" class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-red-600 hover:text-red-700">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah link video
                </button>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6">
            <a href="<?= base_url('dokumentasi') ?>" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Dokumentasi
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('fotos').addEventListener('change', function (e) {
        const box = document.getElementById('fotos-preview');
        box.innerHTML = '';
        Array.from(e.target.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function (ev) {
                const div = document.createElement('div');
                div.className = 'aspect-square rounded-xl overflow-hidden border border-gray-100 bg-gray-50';
                const img = document.createElement('img');
                img.src = ev.target.result;
                img.className = 'w-full h-full object-cover';
                div.appendChild(img);
                box.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    });

    document.getElementById('add-video').addEventListener('click', function () {
        const list = document.getElementById('video-list');
        const row = document.createElement('div');
        row.className = 'video-row space-y-2';
        row.innerHTML =
            '<input type="url" name="video_links[]" placeholder="https://www.youtube.com/watch?v=..." class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">' +
            '<input type="text" name="video_titles[]" placeholder="Judul video (opsional)" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">';
        list.appendChild(row);
    });
});
</script>
