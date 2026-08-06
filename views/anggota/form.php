<?php
/**
 * Form Tambah / Edit Anggota.
 * $anggota = null untuk create, array untuk edit.
 */
$isEdit = $anggota !== null;
$isEdit = $isEdit && !empty($anggota['id']);
$action = $isEdit ? base_url('anggota/update/' . $anggota['id']) : base_url('anggota/store');
$errors = $errors ?? [];
$errors = form_errors() ?: $errors;
$v = function ($key, $default = '') use ($anggota) {
    return old($key, $anggota[$key] ?? $default);
};
$fotoUrl = $isEdit && !empty($anggota['foto']) ? upload_url('anggota', $anggota['foto']) : '';
$periodeDefault = $v('periode_id') ?: ($periodeAktif['id'] ?? '');
?>

<div class="animate-fade-in-up max-w-4xl">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Anggota' : 'Tambah Anggota' ?></h1>
            <p class="text-sm text-gray-500 mt-0.5"><?= $isEdit ? 'Perbarui informasi anggota.' : 'Lengkapi data anggota baru.' ?></p>
        </div>
        <a href="<?= base_url('anggota') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali
        </a>
    </div>

    <form method="POST" action="<?= e($action) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri: Foto -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Foto Anggota</label>
                    <div class="flex flex-col items-center">
                        <div id="fotoPreview" class="w-32 h-32 rounded-2xl overflow-hidden bg-gray-100 flex items-center justify-center border-2 border-dashed <?= $fotoUrl ? 'border-transparent' : 'border-gray-300' ?>">
                            <?php if ($fotoUrl): ?>
                                <img src="<?= e($fotoUrl) ?>" alt="Foto" class="w-full h-full object-cover">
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

            <!-- Kolom Kanan: Data -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i data-lucide="user" class="w-4 h-4 text-red-600"></i>
                        Data Pribadi
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php
                        echo partial('partials/form_input', ['name' => 'nis', 'value' => $v('nis'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Contoh: 2025001', 'icon' => 'hash']);
                        echo partial('partials/form_input', ['name' => 'nama', 'value' => $v('nama'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Nama lengkap anggota', 'icon' => 'user']);
                        echo partial('partials/form_input', ['name' => 'kelas', 'value' => $v('kelas'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Contoh: XI IPA 1', 'icon' => 'graduation-cap']);
                        echo partial('partials/form_input', ['name' => 'nomor_hp', 'value' => $v('nomor_hp'), 'errors' => $errors, 'placeholder' => 'Contoh: 0812xxxxxx', 'icon' => 'smartphone']);
                        echo partial('partials/form_input', ['name' => 'email', 'value' => $v('email'), 'errors' => $errors, 'type' => 'email', 'placeholder' => 'contoh@email.com', 'icon' => 'mail']);
                        ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Jenis Kelamin <span class="text-red-600">*</span></label>
                            <div class="flex gap-4">
                                <?php foreach (['Laki-laki', 'Perempuan'] as $jk): ?>
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="jenis_kelamin" value="<?= e($jk) ?>" <?= $v('jenis_kelamin', 'Laki-laki') === $jk ? 'checked' : '' ?> class="w-4 h-4 text-red-600 border-gray-300 focus:ring-red-500">
                                        <span class="text-sm text-gray-700"><?= e($jk) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <?php if (isset($errors['jenis_kelamin'])): ?><p class="mt-1 text-xs text-red-600"><?= e($errors['jenis_kelamin']) ?></p><?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i data-lucide="network" class="w-4 h-4 text-red-600"></i>
                        Data Organisasi
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php
                        echo partial('partials/form_select', ['name' => 'jabatan', 'value' => $v('jabatan', 'Anggota'), 'errors' => $errors, 'options' => daftar_jabatan()]);
                        echo partial('partials/form_select', ['name' => 'divisi', 'value' => $v('divisi'), 'errors' => $errors, 'options' => daftar_divisi()]);
                        echo partial('partials/form_select', ['name' => 'periode_id', 'value' => $periodeDefault, 'errors' => $errors, 'options' => array_map(fn($p) => $p['nama'], $periodeList)]);
                        echo partial('partials/form_select', ['name' => 'status', 'value' => $v('status', 'Aktif'), 'errors' => $errors, 'options' => ['Aktif', 'Nonaktif']]);
                        echo partial('partials/form_textarea', ['name' => 'alamat', 'value' => $v('alamat'), 'errors' => $errors, 'placeholder' => 'Alamat tempat tinggal', 'rows' => 3]);
                        ?>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="<?= base_url('anggota') ?>" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data' ?>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
