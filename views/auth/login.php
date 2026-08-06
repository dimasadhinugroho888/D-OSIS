<?php
$errors = form_errors();
$flash = flash();
?>

<div class="min-h-screen flex flex-col lg:flex-row">
    <!-- Panel Kiri: Branding -->
    <div class="lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-red-700 via-red-600 to-red-500 text-white flex items-center justify-center px-8 py-16">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/10 rounded-full"></div>
        <div class="absolute -bottom-32 -right-16 w-[28rem] h-[28rem] bg-white/10 rounded-full"></div>
        <div class="absolute top-1/3 right-10 w-32 h-32 bg-white/5 rounded-full"></div>

        <div class="relative max-w-md text-center lg:text-left">
            <div class="flex items-center justify-center lg:justify-start gap-3 mb-8">
                <div class="w-14 h-14 rounded-2xl bg-white/95 flex items-center justify-center shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>
                    </svg>
                </div>
                <div class="text-left">
                    <h1 class="text-2xl font-bold leading-tight"><?= e(APP_NAME) ?></h1>
                    <p class="text-sm text-red-100"><?= e(APP_FULL_NAME) ?></p>
                </div>
            </div>

            <h2 class="text-3xl lg:text-4xl font-bold leading-snug mb-4">
                Kelola Organisasi<br>OSIS dengan Mudah
            </h2>
            <p class="text-red-100 leading-relaxed mb-10">
                Sistem Informasi OSIS terintegrasi untuk mengelola anggota, program kerja,
                keuangan, inventaris, surat menyurat, dan dokumentasi kegiatan dalam satu platform digital.
            </p>

            <div class="grid grid-cols-3 gap-4 text-center">
                <div class="bg-white/10 rounded-xl py-4 px-2 backdrop-blur-sm">
                    <p class="text-2xl font-bold">8+</p>
                    <p class="text-xs text-red-100 mt-1">Modul Lengkap</p>
                </div>
                <div class="bg-white/10 rounded-xl py-4 px-2 backdrop-blur-sm">
                    <p class="text-2xl font-bold">100%</p>
                    <p class="text-xs text-red-100 mt-1">Digital</p>
                </div>
                <div class="bg-white/10 rounded-xl py-4 px-2 backdrop-blur-sm">
                    <p class="text-2xl font-bold">Aman</p>
                    <p class="text-xs text-red-100 mt-1">& Terpercaya</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Kanan: Form Login -->
    <div class="lg:w-1/2 flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-6 lg:hidden">
                    <div class="w-10 h-10 rounded-xl bg-red-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900"><?= e(APP_NAME) ?></h1>
                        <p class="text-xs text-gray-500"><?= e(APP_FULL_NAME) ?></p>
                    </div>
                </div>

                <h3 class="text-2xl font-bold text-gray-900">Selamat Datang Kembali</h3>
                <p class="text-gray-500 mt-1">Masuk untuk mengelola organisasi OSIS Anda.</p>
            </div>

            <?php if (!empty($flash['error'])): ?>
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 flex items-start gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600 mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div class="text-sm text-red-700">
                        <?php foreach ($flash['error'] as $message): ?>
                            <p><?= e($message) ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('login') ?>" class="space-y-5" autocomplete="off">
                <?= csrf_field() ?>

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Username <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input type="text" id="username" name="username" value="<?= e(old('username')) ?>" required
                               class="w-full rounded-xl border <?= isset($errors['username']) ? 'border-red-400' : 'border-gray-300' ?> bg-white py-2.5 pl-11 pr-4 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 transition"
                               placeholder="Masukkan username">
                    </div>
                    <?php if (isset($errors['username'])): ?>
                        <p class="mt-1 text-xs text-red-600"><?= e($errors['username']) ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Password <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="password" name="password" required
                               class="w-full rounded-xl border <?= isset($errors['password']) ? 'border-red-400' : 'border-gray-300' ?> bg-white py-2.5 pl-11 pr-11 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 transition"
                               placeholder="Masukkan password">
                        <button type="button" onclick="togglePassword(this)"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <?php if (isset($errors['password'])): ?>
                        <p class="mt-1 text-xs text-red-600"><?= e($errors['password']) ?></p>
                    <?php endif; ?>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-red-600 py-3 text-sm font-semibold text-white shadow-sm hover:bg-red-700 active:bg-red-800 focus:outline-none focus:ring-4 focus:ring-red-500/30 transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Masuk
                </button>
            </form>

            <div class="mt-8 rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Akun Demo</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                    <div class="rounded-lg bg-gray-50 px-3 py-2">
                        <p class="font-semibold text-gray-700">Admin</p>
                        <p class="text-gray-500 mt-0.5">admin / admin123</p>
                    </div>
                    <div class="rounded-lg bg-gray-50 px-3 py-2">
                        <p class="font-semibold text-gray-700">Pembina</p>
                        <p class="text-gray-500 mt-0.5">pembina / admin123</p>
                    </div>
                    <div class="rounded-lg bg-gray-50 px-3 py-2">
                        <p class="font-semibold text-gray-700">Pengurus</p>
                        <p class="text-gray-500 mt-0.5">pengurus / admin123</p>
                    </div>
                </div>
            </div>

            <p class="text-center text-xs text-gray-400 mt-8">
                &copy; <?= date('Y') ?> <?= e(APP_NAME) ?> v<?= e(APP_VERSION) ?> &middot; <?= e(APP_FULL_NAME) ?>
            </p>
        </div>
    </div>
</div>

<script>
function togglePassword(btn) {
    const input = btn.closest('.relative').querySelector('input');
    input.type = input.type === 'password' ? 'text' : 'password';
    const icon = btn.querySelector('svg');
    icon.classList.toggle('opacity-50');
}
</script>
