<div class="animate-fade-in-up">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Laporan</h1>
        <p class="text-sm text-gray-500 mt-0.5">Pilih jenis laporan untuk melihat dan mengekspor data.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <?php
        $reports = [
            ['label' => 'Laporan Anggota', 'desc' => 'Data anggota OSIS berdasarkan periode.', 'icon' => 'users', 'url' => 'laporan/anggota', 'color' => 'from-red-500 to-rose-600'],
            ['label' => 'Laporan Program Kerja', 'desc' => 'Data program kerja OSIS dan progresnya.', 'icon' => 'clipboard-list', 'url' => 'laporan/program', 'color' => 'from-blue-500 to-indigo-600'],
            ['label' => 'Laporan Keuangan', 'desc' => 'Rekap pemasukan & pengeluaran per tahun.', 'icon' => 'wallet', 'url' => 'laporan/keuangan', 'color' => 'from-emerald-500 to-teal-600'],
            ['label' => 'Laporan Inventaris', 'desc' => 'Data inventaris barang OSIS.', 'icon' => 'box', 'url' => 'laporan/inventaris', 'color' => 'from-violet-500 to-purple-600'],
        ];
        foreach ($reports as $r):
        ?>
            <a href="<?= base_url($r['url']) ?>" class="group bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-start gap-4 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br <?= e($r['color']) ?> flex items-center justify-center text-white shadow-md shrink-0">
                    <i data-lucide="<?= e($r['icon']) ?>" class="w-6 h-6"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 group-hover:text-red-600 transition"><?= e($r['label']) ?></p>
                    <p class="text-xs text-gray-400 mt-0.5"><?= e($r['desc']) ?></p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-300 group-hover:text-red-500 group-hover:translate-x-1 transition-all" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        <?php endforeach; ?>
    </div>
</div>
