<?php $code = 404; $title = 'Halaman Tidak Ditemukan'; $message = $message ?? 'Halaman yang Anda cari tidak ditemukan atau telah dipindahkan.'; ?>

<div class="text-center px-6 animate-fade-in-up">
    <div class="text-[9rem] leading-none font-bold bg-gradient-to-b from-red-500 to-red-700 bg-clip-text text-transparent select-none">404</div>
    <h1 class="text-2xl font-bold text-gray-900 mt-2"><?= e($title) ?></h1>
    <p class="text-gray-500 mt-2 max-w-md mx-auto"><?= e($message) ?></p>
    <a href="<?= base_url('dashboard') ?>"
       class="inline-flex items-center gap-2 mt-8 rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Kembali ke Dashboard
    </a>
</div>
