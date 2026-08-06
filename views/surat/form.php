<?php
$isEdit = $surat !== null;
$action = $isEdit ? base_url('surat/update/' . $surat['id']) : base_url('surat/store');
$errors = form_errors() ?: ($errors ?? []);
$v = function ($key, $default = '') use ($surat) {
    return old($key, $surat[$key] ?? $default);
};
?>

<div class="animate-fade-in-up max-w-3xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Surat' : 'Tambah Surat' ?></h1>
            <p class="text-sm text-gray-500 mt-0.5"><?= $isEdit ? 'Perbarui data surat.' : 'Catat surat masuk atau keluar.' ?></p>
        </div>
        <a href="<?= base_url('surat') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Kembali</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php
                echo partial('partials/form_select', ['name' => 'jenis', 'label' => 'Jenis Surat', 'value' => $v('jenis', 'keluar'), 'errors' => $errors, 'required' => true, 'options' => ['masuk' => 'Surat Masuk', 'keluar' => 'Surat Keluar']]);
                echo partial('partials/form_input', ['name' => 'tanggal', 'value' => $v('tanggal', date('Y-m-d')), 'errors' => $errors, 'required' => true, 'type' => 'date']);
                ?>
                <div class="sm:col-span-2">
                    <label for="nomor_surat" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Nomor Surat <span class="text-red-600">*</span>
                    </label>
                    <div class="flex gap-2">
                        <input type="text" id="nomor_surat" name="nomor_surat" value="<?= e($v('nomor_surat')) ?>" placeholder="Isi otomatis atau manual" class="flex-1 rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                        <button type="button" data-url="<?= e(base_url('surat/nomor')) ?>" onclick="generateSurat('nomor_surat')" class="shrink-0 inline-flex items-center gap-2 rounded-xl border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition" title="Buat nomor otomatis">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7V4h16v3"/><path d="M9 20h6"/><path d="M12 4v16"/></svg>
                            Auto
                        </button>
                    </div>
                    <p class="mt-1 text-xs text-gray-400">Kosongkan untuk menghasilkan nomor otomatis berdasarkan format pengaturan.</p>
                    <?php if (isset($errors['nomor_surat'])): ?>
                        <p class="mt-1 text-xs text-red-600"><?= e($errors['nomor_surat']) ?></p>
                    <?php endif; ?>
                </div>
                <?php
                echo partial('partials/form_input', ['name' => 'asal_tujuan', 'value' => $v('asal_tujuan'), 'errors' => $errors, 'placeholder' => 'Pengirim / asal (surat masuk) atau tujuan (surat keluar)', 'icon' => 'send']);
                ?>
                <div class="sm:col-span-2">
                    <?= partial('partials/form_textarea', ['name' => 'perihal', 'value' => $v('perihal'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Perihal surat', 'rows' => 2]) ?>
                </div>
                <div class="sm:col-span-2">
                    <label for="file" class="block text-sm font-medium text-gray-700 mb-1.5">
                        File PDF <?php if (!$isEdit): ?><span class="text-red-600">*</span><?php endif; ?>
                    </label>
                    <label for="file" class="w-full flex items-center gap-3 rounded-xl border border-dashed border-gray-300 bg-gray-50 py-2.5 px-4 cursor-pointer hover:bg-gray-100 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        <span class="text-sm text-gray-500">Pilih file PDF</span>
                    </label>
                    <input type="file" id="file" name="file" accept="application/pdf,.pdf" class="hidden">
                    <?php if (isset($errors['file'])): ?>
                        <p class="mt-1 text-xs text-red-600"><?= e($errors['file']) ?></p>
                    <?php endif; ?>
                    <?php if ($isEdit && $surat['file']): ?>
                        <p class="mt-1 text-xs text-gray-400">File saat ini: <span class="text-gray-600"><?= e($surat['file']) ?></span></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6">
            <a href="<?= base_url('surat') ?>" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Surat' ?>
            </button>
        </div>
    </form>
</div>
