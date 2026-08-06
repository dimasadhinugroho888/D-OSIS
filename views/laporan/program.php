<div class="animate-fade-in-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Laporan Program Kerja</h1>
            <p class="text-sm text-gray-500 mt-0.5">Data program kerja OSIS.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" action="<?= base_url('laporan/program') ?>" class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="rounded-xl border border-gray-200 bg-white py-2.5 px-3.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                    <option value="">Semua Status</option>
                    <?php foreach (daftar_status_program() as $s): ?>
                        <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            <a href="<?= base_url('laporan/program/pdf' . ($status !== '' ? '?status=' . $status : '')) ?>" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                PDF
            </a>
            <a href="<?= base_url('laporan/program/excel' . ($status !== '' ? '?status=' . $status : '')) ?>" class="inline-flex items-center gap-2 rounded-xl border border-emerald-600 text-emerald-600 px-4 py-2.5 text-sm font-semibold hover:bg-emerald-50 transition">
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
                        <th class="px-5 py-3.5 font-semibold">Program Kerja</th>
                        <th class="px-5 py-3.5 font-semibold hidden sm:table-cell">Divisi</th>
                        <th class="px-5 py-3.5 font-semibold hidden md:table-cell">PJ</th>
                        <th class="px-5 py-3.5 font-semibold hidden lg:table-cell">Tanggal Mulai</th>
                        <th class="px-5 py-3.5 font-semibold hidden lg:table-cell">Tanggal Selesai</th>
                        <th class="px-5 py-3.5 font-semibold">Progress</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="7"><?= partial('partials/empty_state', ['message' => 'Belum ada program kerja', 'icon' => 'clipboard-list']) ?></td></tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                            <tr class="hover:bg-gray-50/70">
                                <td class="px-5 py-3.5 font-semibold text-gray-800"><?= e($r['nama_program']) ?></td>
                                <td class="px-5 py-3.5 hidden sm:table-cell text-gray-600"><?= e($r['divisi'] ?? '-') ?></td>
                                <td class="px-5 py-3.5 hidden md:table-cell text-gray-600"><?= e($r['penanggung_jawab'] ?? '-') ?></td>
                                <td class="px-5 py-3.5 hidden lg:table-cell text-gray-500"><?= e(format_date($r['tanggal_mulai'])) ?></td>
                                <td class="px-5 py-3.5 hidden lg:table-cell text-gray-500"><?= e(format_date($r['tanggal_selesai'])) ?></td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2 min-w-[110px]">
                                        <div class="flex-1 h-1.5 rounded-full bg-gray-100 overflow-hidden">
                                            <div class="h-full rounded-full bg-red-500" style="width: <?= min(100, max(0, (int)$r['progress'])) ?>%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-gray-600"><?= (int)$r['progress'] ?>%</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="badge <?= e(badge_color($r['status'])) ?>"><?= e($r['status']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
