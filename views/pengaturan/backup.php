<div class="animate-fade-in-up max-w-4xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Backup Database</h1>
            <p class="text-sm text-gray-500 mt-0.5">Buat salinan backup database OSIS.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Menu Pengaturan</p>
                <nav class="space-y-1">
                    <a href="<?= base_url('pengaturan/profil') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        <i data-lucide="building-2" class="w-4 h-4"></i> Profil Sekolah
                    </a>
                    <a href="<?= base_url('pengaturan/periode') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        <i data-lucide="calendar-range" class="w-4 h-4"></i> Periode Kepengurusan
                    </a>
                    <a href="<?= base_url('pengaturan/surat') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        <i data-lucide="file-text" class="w-4 h-4"></i> Format Nomor Surat
                    </a>
                    <a href="<?= base_url('pengaturan/backup') ?>" class="flex items-center gap-3 rounded-xl bg-red-50 text-red-700 px-3 py-2.5 text-sm font-semibold">
                        <i data-lucide="database-backup" class="w-4 h-4"></i> Backup Database
                    </a>
                </nav>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 text-center">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-red-50 text-red-600 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-800">Backup Database</h2>
                <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                    Backup akan menyimpan seluruh data aplikasi (pengguna, anggota, keuangan, surat, dll) ke dalam file SQL yang dapat diunduh. Gunakan backup secara rutin untuk mencegah kehilangan data.
                </p>
                <ul class="text-xs text-gray-400 mt-4 space-y-1 max-w-sm mx-auto">
                    <li class="flex items-center justify-center gap-1.5"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-500"></i> Seluruh tabel & data</li>
                    <li class="flex items-center justify-center gap-1.5"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-500"></i> Struktur database</li>
                    <li class="flex items-center justify-center gap-1.5"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-emerald-500"></i> Otomatis diunduh setelah dibuat</li>
                </ul>
                <form method="POST" action="<?= base_url('pengaturan/backup') ?>" data-confirm="Buat backup database sekarang?" class="mt-6">
                    <?= csrf_field() ?>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        Buat & Unduh Backup
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
