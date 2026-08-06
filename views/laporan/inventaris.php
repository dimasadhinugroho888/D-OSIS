<div class="animate-fade-in-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Laporan Inventaris</h1>
            <p class="text-sm text-gray-500 mt-0.5">Data inventaris barang OSIS.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= base_url('laporan/inventaris/pdf') ?>" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                PDF
            </a>
            <a href="<?= base_url('laporan/inventaris/excel') ?>" class="inline-flex items-center gap-2 rounded-xl border border-emerald-600 text-emerald-600 px-4 py-2.5 text-sm font-semibold hover:bg-emerald-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Excel
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto dosis-scrollbar">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase tracking-wider text-gray-500 bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama Barang</th>
                        <th class="px-5 py-3.5 font-semibold hidden sm:table-cell">Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Jumlah</th>
                        <th class="px-5 py-3.5 font-semibold hidden md:table-cell">Kondisi</th>
                        <th class="px-5 py-3.5 font-semibold hidden lg:table-cell">Lokasi</th>
                        <th class="px-5 py-3.5 font-semibold hidden lg:table-cell">Tgl Pembelian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="6"><?= partial('partials/empty_state', ['message' => 'Belum ada data inventaris', 'icon' => 'box']) ?></td></tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                            <tr class="hover:bg-gray-50/70">
                                <td class="px-5 py-3.5 font-semibold text-gray-800"><?= e($r['nama_barang']) ?></td>
                                <td class="px-5 py-3.5 hidden sm:table-cell text-gray-600"><?= e($r['kategori'] ?? '-') ?></td>
                                <td class="px-5 py-3.5 text-gray-700"><?= (int)$r['jumlah'] ?></td>
                                <td class="px-5 py-3.5 hidden md:table-cell">
                                    <span class="badge <?= e(badge_color($r['kondisi'])) ?>"><?= e($r['kondisi']) ?></span>
                                </td>
                                <td class="px-5 py-3.5 hidden lg:table-cell text-gray-600"><?= e($r['lokasi_penyimpanan'] ?? '-') ?></td>
                                <td class="px-5 py-3.5 hidden lg:table-cell text-gray-500"><?= e(format_date($r['tanggal_pembelian'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
