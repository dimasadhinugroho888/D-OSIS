<?php
$isEdit = $pengumuman !== null;
$action = $isEdit ? base_url('pengumuman/update/' . $pengumuman['id']) : base_url('pengumuman/store');
$errors = form_errors() ?: ($errors ?? []);
$v = function ($key, $default = '') use ($pengumuman) {
    return old($key, $pengumuman[$key] ?? $default);
};
$tanggalValue = $v('tanggal_publikasi');
if ($tanggalValue !== '' && $tanggalValue !== null) {
    $ts = strtotime($tanggalValue);
    $tanggalValue = $ts !== false ? date('Y-m-d\TH:i', $ts) : $tanggalValue;
}
?>

<div class="animate-fade-in-up max-w-3xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Pengumuman' : 'Buat Pengumuman' ?></h1>
            <p class="text-sm text-gray-500 mt-0.5"><?= $isEdit ? 'Perbarui pengumuman.' : 'Publikasikan pengumuman baru.' ?></p>
        </div>
        <a href="<?= base_url('pengumuman') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Kembali</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php
                echo partial('partials/form_input', ['name' => 'judul', 'value' => $v('judul'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Judul pengumuman', 'icon' => 'megaphone']);
                echo partial('partials/form_input', ['name' => 'tanggal_publikasi', 'label' => 'Tanggal & Waktu Publikasi', 'value' => $tanggalValue, 'errors' => $errors, 'required' => true, 'type' => 'datetime-local']);
                ?>
                <div class="sm:col-span-2">
                    <?= partial('partials/form_textarea', ['name' => 'isi', 'value' => $v('isi'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Isi pengumuman...', 'rows' => 6]) ?>
                </div>
                <div class="sm:col-span-2">
                    <label for="lampiran" class="block text-sm font-medium text-gray-700 mb-1.5">Lampiran (opsional)</label>
                    <label for="lampiran" class="w-full flex items-center gap-3 rounded-xl border border-dashed border-gray-300 bg-gray-50 py-2.5 px-4 cursor-pointer hover:bg-gray-100 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        <span class="text-sm text-gray-500">Pilih file PDF</span>
                    </label>
                    <input type="file" id="lampiran" name="lampiran" accept="application/pdf,.pdf" class="hidden">
                    <?php if (isset($errors['lampiran'])): ?>
                        <p class="mt-1 text-xs text-red-600"><?= e($errors['lampiran']) ?></p>
                    <?php endif; ?>
                    <?php if ($isEdit && $pengumuman['lampiran']): ?>
                        <p class="mt-1 text-xs text-gray-400">Lampiran saat ini: <span class="text-gray-600"><?= e($pengumuman['lampiran']) ?></span></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6">
            <a href="<?= base_url('pengumuman') ?>" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                <?= $isEdit ? 'Simpan Perubahan' : 'Publikasikan' ?>
            </button>
        </div>
    </form>
</div>
