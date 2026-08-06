<?php
$months = [1 => 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
?>

<div class="animate-fade-in-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Laporan Keuangan</h1>
            <p class="text-sm text-gray-500 mt-0.5">Rekap pemasukan & pengeluaran per bulan.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" action="<?= base_url('keuangan/laporan') ?>" class="flex items-center gap-2">
                <input type="number" name="tahun" value="<?= e($tahun) ?>" min="2000" max="2100" class="w-28 rounded-xl border border-gray-200 bg-gray-50 py-2.5 px-3.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                <button type="submit" class="rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 transition">Tampilkan</button>
            </form>
            <a href="<?= base_url('keuangan/export-pdf?tahun=' . $tahun) ?>" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                PDF
            </a>
            <a href="<?= base_url('keuangan/export-excel?tahun=' . $tahun) ?>" class="inline-flex items-center gap-2 rounded-xl border border-emerald-600 text-emerald-600 px-4 py-2.5 text-sm font-semibold hover:bg-emerald-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Excel
            </a>
        </div>
    </div>

    <!-- Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-sm text-gray-500">Total Pemasukan <?= e($tahun) ?></p>
            <p class="text-2xl font-bold text-emerald-600 mt-1"><?= e(format_rupiah($totalMasuk)) ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center">
            <p class="text-sm text-gray-500">Total Pengeluaran <?= e($tahun) ?></p>
            <p class="text-2xl font-bold text-red-600 mt-1"><?= e(format_rupiah($totalKeluar)) ?></p>
        </div>
        <div class="bg-gradient-to-br from-red-600 to-red-500 rounded-2xl shadow-sm p-5 text-center text-white">
            <p class="text-sm text-red-100">Saldo Akhir</p>
            <p class="text-2xl font-bold mt-1"><?= e(format_rupiah($saldo)) ?></p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto dosis-scrollbar">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase tracking-wider text-gray-500 bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Bulan</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Pemasukan</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Pengeluaran</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Selisih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php
                    $grandMasuk = 0; $grandKeluar = 0;
                    foreach ($months as $i => $name):
                        $row = null;
                        foreach ($rekap as $r) { if ((int)$r['bulan'] === $i) { $row = $r; break; } }
                        $masuk = $row ? (float)$row['masuk'] : 0;
                        $keluar = $row ? (float)$row['keluar'] : 0;
                        $grandMasuk += $masuk; $grandKeluar += $keluar;
                        $selisih = $masuk - $keluar;
                    ?>
                        <tr class="hover:bg-gray-50/70">
                            <td class="px-5 py-3.5 font-medium text-gray-800"><?= e($name) ?> <?= e($tahun) ?></td>
                            <td class="px-5 py-3.5 text-right text-emerald-600 font-semibold"><?= e(format_rupiah($masuk)) ?></td>
                            <td class="px-5 py-3.5 text-right text-red-600 font-semibold"><?= e(format_rupiah($keluar)) ?></td>
                            <td class="px-5 py-3.5 text-right font-semibold <?= $selisih >= 0 ? 'text-gray-800' : 'text-red-600' ?>"><?= e(format_rupiah($selisih)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="bg-gray-50 border-t border-gray-100">
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-gray-800">Total</td>
                        <td class="px-5 py-3.5 text-right font-bold text-emerald-600"><?= e(format_rupiah($grandMasuk)) ?></td>
                        <td class="px-5 py-3.5 text-right font-bold text-red-600"><?= e(format_rupiah($grandKeluar)) ?></td>
                        <td class="px-5 py-3.5 text-right font-bold text-gray-900"><?= e(format_rupiah($grandMasuk - $grandKeluar)) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
