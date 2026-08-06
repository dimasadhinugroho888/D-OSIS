<?php
$sectionConfig = [
    'Anggota'       => ['url' => 'anggota/{id}', 'title' => 'nama', 'sub' => fn($r) => ($r['nis'] ?? '') . ' &middot; ' . ($r['kelas'] ?? '')],
    'Program Kerja' => ['url' => 'program/edit/{id}', 'title' => 'nama_program', 'sub' => fn($r) => ($r['divisi'] ?? '') . ' &middot; ' . ($r['status'] ?? '')],
    'Agenda'        => ['url' => 'agenda/edit/{id}', 'title' => 'nama_agenda', 'sub' => fn($r) => format_date($r['tanggal'] ?? '')],
    'Pengumuman'    => ['url' => 'pengumuman/edit/{id}', 'title' => 'judul', 'sub' => fn($r) => format_date($r['tanggal_publikasi'] ?? '', true)],
    'Inventaris'    => ['url' => 'inventaris/edit/{id}', 'title' => 'nama_barang', 'sub' => fn($r) => ($r['kategori'] ?? '') . ' &middot; ' . ($r['kondisi'] ?? '')],
    'Surat'         => ['url' => 'surat/edit/{id}', 'title' => 'nomor_surat', 'sub' => fn($r) => $r['perihal'] ?? ''],
    'Proposal & LPJ' => ['url' => 'proposal/edit/{id}', 'title' => 'nama_kegiatan', 'sub' => fn($r) => ($r['jenis'] ?? '') . ' &middot; ' . ($r['status'] ?? '')],
    'Arsip'         => ['url' => 'arsip/edit/{id}', 'title' => 'judul', 'sub' => fn($r) => $r['kategori'] ?? ''],
];
?>

<div class="animate-fade-in-up">
    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Hasil Pencarian</h1>
        <p class="text-sm text-gray-500 mt-0.5">Menampilkan <?= e($total) ?> hasil untuk &ldquo;<span class="font-semibold text-gray-700"><?= e($q) ?></span>&rdquo;</p>
    </div>

    <form method="GET" action="<?= base_url('search') ?>" class="flex gap-2 mb-6 max-w-xl">
        <div class="relative flex-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari lagi..." class="w-full rounded-xl border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
        </div>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800 transition">Cari</button>
    </form>

    <?php if ($total === 0): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <h2 class="font-semibold text-gray-700">Tidak ada hasil</h2>
            <p class="text-sm text-gray-400 mt-1">Tidak ditemukan data untuk &ldquo;<?= e($q) ?>&rdquo;.</p>
        </div>
    <?php else: ?>
        <div class="space-y-5">
            <?php foreach ($results as $label => $rows): if (empty($rows)) continue; ?>
                <?php $cfg = $sectionConfig[$label] ?? ['url' => '', 'title' => 'nama', 'sub' => null]; ?>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="font-semibold text-gray-800"><?= e($label) ?></h2>
                        <span class="badge bg-gray-100 text-gray-600"><?= count($rows) ?></span>
                    </div>
                    <ul class="divide-y divide-gray-50">
                        <?php foreach ($rows as $r): ?>
                            <li>
                                <a href="<?= e(base_url(str_replace('{id}', (string)$r['id'], $cfg['url']))) ?>" class="flex items-center gap-3 px-5 py-3.5 hover:bg-gray-50/70 transition">
                                    <div class="w-9 h-9 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                                        <i data-lucide="<?= e($label === 'Anggota' ? 'user' : ($label === 'Surat' ? 'mail' : ($label === 'Pengumuman' ? 'megaphone' : ($label === 'Proposal & LPJ' ? 'file-text' : 'search')))) ?>" class="w-4 h-4"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-800 text-sm truncate"><?= e($r[$cfg['title']] ?? '') ?></p>
                                        <?php if ($cfg['sub']): ?>
                                            <p class="text-xs text-gray-400 truncate"><?= $cfg['sub']($r) ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
