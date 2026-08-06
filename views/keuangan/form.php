<?php
$isEdit = $transaksi !== null;
$action = $isEdit ? base_url('keuangan/update/' . $transaksi['id']) : base_url('keuangan/store');
$errors = form_errors() ?: ($errors ?? []);
$v = function ($key, $default = '') use ($transaksi) {
    return old($key, $transaksi[$key] ?? $default);
};
$kategori = [
    'Iuran Anggota', 'Donasi', 'Penjualan', 'Sumbangan', 'Sponsorship', 'Kas Masuk',
    'Konsumsi', 'Perlengkapan', 'Transportasi', 'Cetak & Fotokopi', 'Dokumentasi', 'Lainnya',
];
?>

<div class="animate-fade-in-up max-w-3xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Transaksi' : 'Tambah Transaksi' ?></h1>
            <p class="text-sm text-gray-500 mt-0.5"><?= $isEdit ? 'Perbarui transaksi keuangan.' : 'Catat pemasukan atau pengeluaran.' ?></p>
        </div>
        <a href="<?= base_url('keuangan') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Kembali</a>
    </div>

    <form method="POST" action="<?= e($action) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Jenis Transaksi <span class="text-red-600">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis" value="pemasukan" class="hidden peer" <?= $v('jenis', 'pemasukan') === 'pemasukan' ? 'checked' : '' ?>>
                        <div class="rounded-xl border-2 border-gray-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/50 p-4 flex items-center gap-3 transition">
                            <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Pemasukan</p>
                                <p class="text-xs text-gray-500">Uang masuk</p>
                            </div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis" value="pengeluaran" class="hidden peer" <?= $v('jenis') === 'pengeluaran' ? 'checked' : '' ?>>
                        <div class="rounded-xl border-2 border-gray-200 peer-checked:border-red-500 peer-checked:bg-red-50/50 p-4 flex items-center gap-3 transition">
                            <div class="w-9 h-9 rounded-lg bg-red-50 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Pengeluaran</p>
                                <p class="text-xs text-gray-500">Uang keluar</p>
                            </div>
                        </div>
                    </label>
                </div>
                <?php if (isset($errors['jenis'])): ?><p class="mt-1 text-xs text-red-600"><?= e($errors['jenis']) ?></p><?php endif; ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php
                echo partial('partials/form_input', ['name' => 'tanggal', 'value' => $v('tanggal', date('Y-m-d')), 'errors' => $errors, 'required' => true, 'type' => 'date', 'label' => 'Tanggal']);
                echo partial('partials/form_input', ['name' => 'nominal', 'value' => $v('nominal'), 'errors' => $errors, 'required' => true, 'type' => 'number', 'min' => 0, 'placeholder' => '0', 'icon' => 'banknote']);
                echo partial('partials/form_select', ['name' => 'kategori', 'value' => $v('kategori'), 'errors' => $errors, 'required' => true, 'options' => $kategori]);
                ?>
                <div>
                    <label for="bukti" class="block text-sm font-medium text-gray-700 mb-1.5">Upload Bukti <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <label for="bukti" class="w-full flex items-center gap-3 rounded-xl border border-dashed border-gray-300 bg-gray-50 py-2.5 px-4 cursor-pointer hover:bg-gray-100 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        <span class="text-sm text-gray-500">Pilih gambar bukti</span>
                    </label>
                    <input type="file" id="bukti" name="bukti" accept="image/*" class="hidden">
                    <?php if ($isEdit && $transaksi['bukti']): ?>
                        <a href="<?= e(upload_url('keuangan', $transaksi['bukti'])) ?>" target="_blank" class="mt-2 inline-flex items-center gap-1 text-xs text-blue-600 hover:underline">Lihat bukti saat ini</a>
                    <?php endif; ?>
                </div>
                <div class="sm:col-span-2">
                    <?= partial('partials/form_textarea', ['name' => 'keterangan', 'value' => $v('keterangan'), 'errors' => $errors, 'placeholder' => 'Keterangan transaksi', 'rows' => 3]) ?>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6">
            <a href="<?= base_url('keuangan') ?>" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Transaksi' ?>
            </button>
        </div>
    </form>
</div>
