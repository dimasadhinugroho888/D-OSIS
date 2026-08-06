<?php
$isEdit = $barang !== null;
$action = $isEdit ? base_url('inventaris/update/' . $barang['id']) : base_url('inventaris/store');
$errors = form_errors() ?: ($errors ?? []);
$v = function ($key, $default = '') use ($barang) {
    return old($key, $barang[$key] ?? $default);
};
$fotoUrl = $isEdit && !empty($barang['foto']) ? upload_url('inventaris', $barang['foto']) : '';
?>

<div class="animate-fade-in-up max-w-4xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Barang' : 'Tambah Barang' ?></h1>
            <p class="text-sm text-gray-500 mt-0.5"><?= $isEdit ? 'Perbarui data barang.' : 'Tambahkan barang inventaris baru.' ?></p>
        </div>
        <a href="<?= base_url('inventaris') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Kembali</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Foto Barang</label>
                    <div class="flex flex-col items-center">
                        <div id="fotoPreview" class="w-40 h-40 rounded-2xl overflow-hidden bg-gray-100 flex items-center justify-center border-2 border-dashed <?= $fotoUrl ? 'border-transparent' : 'border-gray-300' ?>">
                            <?php if ($fotoUrl): ?>
                                <img src="<?= e($fotoUrl) ?>" alt="Foto Barang" class="w-full h-full object-cover">
                            <?php else: ?>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            <?php endif; ?>
                        </div>
                        <label for="foto" class="mt-4 inline-flex items-center gap-2 rounded-xl border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            Pilih Foto
                        </label>
                        <input type="file" id="foto" name="foto" accept="image/*" class="hidden" onchange="previewImage(this, 'fotoPreview')">
                        <p class="text-[11px] text-gray-400 mt-2 text-center">JPG, PNG, GIF, WEBP<br>Maks. 2 MB</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php
                        echo partial('partials/form_input', ['name' => 'nama_barang', 'value' => $v('nama_barang'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Nama barang', 'icon' => 'box']);
                        echo partial('partials/form_input', ['name' => 'kategori', 'value' => $v('kategori'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Contoh: Elektronik, Perabotan', 'icon' => 'tag']);
                        echo partial('partials/form_input', ['name' => 'jumlah', 'value' => $v('jumlah', 1), 'errors' => $errors, 'required' => true, 'type' => 'number', 'min' => 0, 'icon' => 'layers']);
                        echo partial('partials/form_select', ['name' => 'kondisi', 'value' => $v('kondisi', 'Baik'), 'errors' => $errors, 'required' => true, 'options' => daftar_kondisi()]);
                        echo partial('partials/form_input', ['name' => 'lokasi_penyimpanan', 'value' => $v('lokasi_penyimpanan'), 'errors' => $errors, 'placeholder' => 'Contoh: Ruang OSIS', 'icon' => 'map-pin']);
                        echo partial('partials/form_input', ['name' => 'tanggal_pembelian', 'value' => $v('tanggal_pembelian'), 'errors' => $errors, 'type' => 'date', 'label' => 'Tanggal Pembelian']);
                        ?>
                        <div class="sm:col-span-2">
                            <?= partial('partials/form_textarea', ['name' => 'keterangan', 'value' => $v('keterangan'), 'errors' => $errors, 'placeholder' => 'Keterangan tambahan', 'rows' => 3]) ?>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 mt-6">
                    <a href="<?= base_url('inventaris') ?>" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Barang' ?>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
