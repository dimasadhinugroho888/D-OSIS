<?php
$get = function ($key) use ($data) {
    return $data[$key] ?? '';
};
?>

<div class="animate-fade-in-up max-w-4xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Format Nomor Surat</h1>
            <p class="text-sm text-gray-500 mt-0.5">Konfigurasi format nomor surat otomatis.</p>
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
                    <a href="<?= base_url('pengaturan/surat') ?>" class="flex items-center gap-3 rounded-xl bg-red-50 text-red-700 px-3 py-2.5 text-sm font-semibold">
                        <i data-lucide="file-text" class="w-4 h-4"></i> Format Nomor Surat
                    </a>
                    <a href="<?= base_url('pengaturan/backup') ?>" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                        <i data-lucide="database-backup" class="w-4 h-4"></i> Backup Database
                    </a>
                </nav>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                <h2 class="font-semibold text-gray-800 mb-1">Format Nomor Surat</h2>
                <p class="text-xs text-gray-400 mb-4">
                    Gunakan placeholder: <code class="bg-gray-100 px-1.5 py-0.5 rounded text-[11px]">{no}</code> (nomor urut),
                    <code class="bg-gray-100 px-1.5 py-0.5 rounded text-[11px]">{kode}</code> (kode surat),
                    <code class="bg-gray-100 px-1.5 py-0.5 rounded text-[11px]">{bulan}</code> (angka Romawi),
                    <code class="bg-gray-100 px-1.5 py-0.5 rounded text-[11px]">{tahun}</code>, dan teks bebas seperti OSIS.
                </p>
                <form method="POST" action="<?= base_url('pengaturan/surat/save') ?>">
                    <?= csrf_field() ?>
                    <div class="space-y-4">
                        <div>
                            <label for="format_nomor_surat" class="block text-sm font-medium text-gray-700 mb-1.5">Format Nomor Surat</label>
                            <input type="text" id="format_nomor_surat" name="format_nomor_surat" value="<?= e($get('format_nomor_surat', '{no}/{OSIS}/{kode}/{bulan}/{tahun}')) ?>" class="w-full rounded-xl border border-gray-300 bg-white py-2.5 px-4 text-sm font-mono text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="kode_surat_masuk" class="block text-sm font-medium text-gray-700 mb-1.5">Kode Surat Masuk</label>
                                <input type="text" id="kode_surat_masuk" name="kode_surat_masuk" value="<?= e($get('kode_surat_masuk', 'SM')) ?>" class="w-full rounded-xl border border-gray-300 bg-white py-2.5 px-4 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                            </div>
                            <div>
                                <label for="kode_surat_keluar" class="block text-sm font-medium text-gray-700 mb-1.5">Kode Surat Keluar</label>
                                <input type="text" id="kode_surat_keluar" name="kode_surat_keluar" value="<?= e($get('kode_surat_keluar', 'SK')) ?>" class="w-full rounded-xl border border-gray-300 bg-white py-2.5 px-4 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end mt-6">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">Simpan Format</button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                <h2 class="font-semibold text-gray-800 mb-3">Contoh Hasil</h2>
                <div class="space-y-2 text-sm text-gray-600">
                    <p><span class="text-gray-400">Surat Masuk:</span> <code class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">001/OSIS/<?= e($get('kode_surat_masuk', 'SM')) ?>/<?= e(roman_month(date('n'))) ?>/<?= date('Y') ?></code></p>
                    <p><span class="text-gray-400">Surat Keluar:</span> <code class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">001/OSIS/<?= e($get('kode_surat_keluar', 'SK')) ?>/<?= e(roman_month(date('n'))) ?>/<?= date('Y') ?></code></p>
                </div>
            </div>
        </div>
    </div>
</div>
