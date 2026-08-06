<?php $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']; ?>

<div class="animate-fade-in-up">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Laporan Keuangan</h1>
            <p class="text-sm text-gray-500 mt-0.5">Rekap pemasukan & pengeluaran per bulan.</p>
        </div>
        <form method="GET" action="<?= base_url('laporan/keuangan') ?>" class="flex items-center gap-2">
            <input type="number" name="tahun" value="<?= (int)$tahun ?>" min="2000" max="2100" class="w-28 rounded-xl border border-gray-200 bg-white py-2.5 px-3.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
            <button type="submit" class="rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 transition">Tampilkan</button>
        </form>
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
                            <td class="px-5 py-3.5 font-medium text-gray-800"><?= e($name) ?> <?= (int)$tahun ?></td>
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
