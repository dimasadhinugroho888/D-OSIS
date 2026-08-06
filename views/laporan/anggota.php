<div class="animate-fade-in-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Laporan Anggota</h1>
            <p class="text-sm text-gray-500 mt-0.5">Data anggota OSIS.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" action="<?= base_url('laporan/anggota') ?>" class="flex items-center gap-2">
                <select name="periode_id" onchange="this.form.submit()" class="rounded-xl border border-gray-200 bg-white py-2.5 px-3.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                    <option value="">Semua Periode</option>
                    <?php foreach ($periodeList as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" <?= (int)$periodeId === (int)$p['id'] ? 'selected' : '' ?>><?= e($p['nama']) ?> (<?= (int)$p['tahun_awal'] ?>-<?= (int)$p['tahun_akhir'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </form>
            <a href="<?= base_url('laporan/anggota/pdf' . ($periodeId !== '' ? '?periode_id=' . $periodeId : '')) ?>" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                PDF
            </a>
            <a href="<?= base_url('laporan/anggota/excel') ?>" class="inline-flex items-center gap-2 rounded-xl border border-emerald-600 text-emerald-600 px-4 py-2.5 text-sm font-semibold hover:bg-emerald-50 transition">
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
                        <th class="px-5 py-3.5 font-semibold">NIS</th>
                        <th class="px-5 py-3.5 font-semibold">Nama</th>
                        <th class="px-5 py-3.5 font-semibold hidden sm:table-cell">JK</th>
                        <th class="px-5 py-3.5 font-semibold hidden md:table-cell">Kelas</th>
                        <th class="px-5 py-3.5 font-semibold hidden lg:table-cell">Jabatan</th>
                        <th class="px-5 py-3.5 font-semibold hidden lg:table-cell">Divisi</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="7"><?= partial('partials/empty_state', ['message' => 'Belum ada data anggota', 'icon' => 'users']) ?></td></tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                            <tr class="hover:bg-gray-50/70">
                                <td class="px-5 py-3.5 font-medium text-gray-700"><?= e($r['nis']) ?></td>
                                <td class="px-5 py-3.5 font-semibold text-gray-800"><?= e($r['nama']) ?></td>
                                <td class="px-5 py-3.5 hidden sm:table-cell text-gray-600"><?= e($r['jenis_kelamin']) ?></td>
                                <td class="px-5 py-3.5 hidden md:table-cell text-gray-600"><?= e($r['kelas'] ?? '-') ?></td>
                                <td class="px-5 py-3.5 hidden lg:table-cell text-gray-600"><?= e($r['jabatan'] ?? '-') ?></td>
                                <td class="px-5 py-3.5 hidden lg:table-cell text-gray-600"><?= e($r['divisi'] ?? '-') ?></td>
                                <td class="px-5 py-3.5">
                                    <span class="badge <?= e(badge_color($r['status'])) ?>"><?= e($r['status']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="bg-gray-50 border-t border-gray-100">
                    <tr>
                        <td colspan="6" class="px-5 py-3.5 font-bold text-gray-800">Total</td>
                        <td class="px-5 py-3.5 font-bold text-gray-800"><?= count($rows) ?> orang</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
