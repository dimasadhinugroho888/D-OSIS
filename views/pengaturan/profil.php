<?php
$errors = form_errors() ?: [];
$get = function ($key) use ($data) {
    return $data[$key] ?? '';
};
$logo = $get('logo_sekolah');
?>

<div class="animate-fade-in-up max-w-4xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Profil Sekolah</h1>
            <p class="text-sm text-gray-500 mt-0.5">Pengaturan identitas sekolah & organisasi OSIS.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Menu Pengaturan</p>
                <nav class="space-y-1">
                    <a href="<?= base_url('pengaturan/profil') ?>" class="flex items-center gap-3 rounded-xl bg-red-50 text-red-700 px-3 py-2.5 text-sm font-semibold">
                        <i data-lucide="building-2" class="w-4 h-4"></i> Profil Sekolah
                    </a>
                    <a href="<?= base_url('pengaturan/periode') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        <i data-lucide="calendar-range" class="w-4 h-4"></i> Periode Kepengurusan
                    </a>
                    <a href="<?= base_url('pengaturan/surat') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        <i data-lucide="file-text" class="w-4 h-4"></i> Format Nomor Surat
                    </a>
                    <a href="<?= base_url('pengaturan/backup') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        <i data-lucide="database-backup" class="w-4 h-4"></i> Backup Database
                    </a>
                </nav>
            </div>
        </div>

        <div class="lg:col-span-2">
            <form method="POST" action="<?= base_url('pengaturan/profil/save') ?>" enctype="multipart/form-data" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                <?= csrf_field() ?>
                <div class="flex items-center gap-4 mb-6">
                    <div class="relative">
                        <div id="logoPreview" class="w-16 h-16 rounded-2xl overflow-hidden bg-gray-100 flex items-center justify-center border-2 border-dashed <?= $logo ? 'border-transparent' : 'border-gray-300' ?>">
                            <?php if ($logo): ?>
                                <img src="<?= e(upload_url('pengaturan', $logo)) ?>" alt="Logo Sekolah" class="w-full h-full object-cover">
                            <?php else: ?>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Logo Sekolah</p>
                        <p class="text-xs text-gray-400">JPG, PNG, GIF, WEBP &middot; Maks. 2 MB</p>
                        <label for="logo_sekolah" class="mt-2 inline-flex items-center gap-2 rounded-xl border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 cursor-pointer transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            Ganti Logo
                        </label>
                        <input type="file" id="logo_sekolah" name="logo_sekolah" accept="image/*" class="hidden" onchange="previewImage(this, 'logoPreview')">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php
                    echo partial('partials/form_input', ['name' => 'nama_sekolah', 'label' => 'Nama Sekolah', 'value' => $get('nama_sekolah'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Nama sekolah', 'icon' => 'building-2']);
                    echo partial('partials/form_input', ['name' => 'nama_osis', 'label' => 'Nama OSIS', 'value' => $get('nama_osis'), 'errors' => $errors, 'placeholder' => 'Contoh: OSIS SMAN 1', 'icon' => 'shield']);
                    echo partial('partials/form_input', ['name' => 'email_sekolah', 'label' => 'Email Sekolah', 'value' => $get('email_sekolah'), 'errors' => $errors, 'placeholder' => 'email@sekolah.sch.id', 'icon' => 'mail']);
                    echo partial('partials/form_input', ['name' => 'telepon_sekolah', 'label' => 'Telepon Sekolah', 'value' => $get('telepon_sekolah'), 'errors' => $errors, 'placeholder' => 'Telepon / WhatsApp', 'icon' => 'phone']);
                    echo partial('partials/form_input', ['name' => 'tahun_ajaran', 'label' => 'Tahun Ajaran', 'value' => $get('tahun_ajaran'), 'errors' => $errors, 'placeholder' => 'Contoh: 2025/2026', 'icon' => 'calendar']);
                    ?>
                    <div class="sm:col-span-2">
                        <?= partial('partials/form_textarea', ['name' => 'alamat_sekolah', 'label' => 'Alamat Sekolah', 'value' => $get('alamat_sekolah'), 'errors' => $errors, 'placeholder' => 'Alamat lengkap sekolah', 'rows' => 3]) ?>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>
</div>
