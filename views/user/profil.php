<?php
$errors = form_errors() ?: [];
$v = function ($key, $default = '') use ($user) {
    return old($key, $user[$key] ?? $default);
};
$roleLabels = ['administrator' => 'Administrator', 'pembina' => 'Pembina', 'pengurus' => 'Pengurus'];
?>

<div class="animate-fade-in-up max-w-2xl">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Profil Saya</h1>
        <p class="text-sm text-gray-500 mt-0.5">Kelola informasi akun Anda.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-5">
        <div class="p-6 sm:p-8 flex items-center gap-5 border-b border-gray-100">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-500 to-rose-600 text-white flex items-center justify-center shadow-lg shrink-0">
                <span class="text-2xl font-bold"><?= e(strtoupper(mb_substr($user['nama'], 0, 1))) ?></span>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800"><?= e($user['nama']) ?></h2>
                <span class="badge <?= $user['role'] === 'administrator' ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : ($user['role'] === 'pembina' ? 'bg-sky-50 text-sky-700 ring-1 ring-sky-200' : 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200') ?>">
                    <?= e($roleLabels[$user['role']] ?? $user['role']) ?>
                </span>
                <span class="badge <?= e(badge_color($user['status'])) ?>"><?= e($user['status']) ?></span>
            </div>
        </div>
    </div>

    <form method="POST" action="<?= base_url('profil/update') ?>" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
        <?= csrf_field() ?>
        <h2 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="user" class="w-4 h-4 text-red-600"></i>
            Informasi Akun
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <?php
            echo partial('partials/form_input', ['name' => 'nama', 'value' => $v('nama'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Nama lengkap', 'icon' => 'user']);
            echo partial('partials/form_input', ['name' => 'username', 'value' => $v('username'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Username', 'icon' => 'at-sign']);
            echo partial('partials/form_input', ['name' => 'password', 'type' => 'password', 'value' => $v('password'), 'errors' => $errors, 'placeholder' => 'Kosongkan jika tidak diganti', 'icon' => 'lock']);
            ?>
        </div>
        <div class="flex justify-end mt-5">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">Simpan Profil</button>
        </div>
    </form>
</div>
