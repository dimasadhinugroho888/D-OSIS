<?php
$isEdit = $user !== null;
$action = $isEdit ? base_url('user/update/' . $user['id']) : base_url('user/store');
$errors = form_errors() ?: ($errors ?? []);
$v = function ($key, $default = '') use ($user) {
    return old($key, $user[$key] ?? $default);
};
?>

<div class="animate-fade-in-up max-w-3xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna' ?></h1>
            <p class="text-sm text-gray-500 mt-0.5"><?= $isEdit ? 'Perbarui akun pengguna.' : 'Buat akun pengguna baru.' ?></p>
        </div>
        <a href="<?= base_url('user') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Kembali</a>
    </div>

    <form method="POST" action="<?= e($action) ?>">
        <?= csrf_field() ?>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php
                echo partial('partials/form_input', ['name' => 'nama', 'value' => $v('nama'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Nama lengkap', 'icon' => 'user']);
                echo partial('partials/form_input', ['name' => 'username', 'value' => $v('username'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Username minimal 3 karakter', 'icon' => 'at-sign']);
                echo partial('partials/form_select', ['name' => 'role', 'label' => 'Peran', 'value' => $v('role'), 'errors' => $errors, 'required' => true, 'options' => ['administrator' => 'Administrator', 'pembina' => 'Pembina', 'pengurus' => 'Pengurus']]);
                echo partial('partials/form_select', ['name' => 'status', 'value' => $v('status', 'Aktif'), 'errors' => $errors, 'options' => ['Aktif', 'Nonaktif']]);
                echo partial('partials/form_input', ['name' => 'password', 'type' => 'password', 'value' => $v('password'), 'errors' => $errors, 'required' => !$isEdit, 'placeholder' => $isEdit ? 'Kosongkan jika tidak diganti' : 'Minimal 6 karakter', 'icon' => 'lock']);
                ?>
            </div>
            <?php if ($isEdit): ?>
                <div class="mt-4 rounded-xl bg-amber-50 border border-amber-200 p-3 text-xs text-amber-700 flex items-start gap-2">
                    <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
                    <span>Biarkan kolom kata sandi kosong jika tidak ingin mengubah kata sandi pengguna ini.</span>
                </div>
            <?php endif; ?>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6">
            <a href="<?= base_url('user') ?>" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' ?>
            </button>
        </div>
    </form>
</div>
