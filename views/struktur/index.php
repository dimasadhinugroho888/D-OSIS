<?php
$canEdit = can('edit', 'struktur');
$anggotaList = (new Anggota())->where(['status' => 'Aktif'], 'nama ASC');
$jabatanMap = ['ketua' => 'Ketua', 'wakil_ketua' => 'Wakil Ketua', 'sekretaris' => 'Sekretaris', 'bendahara' => 'Bendahara'];
$current = [];
foreach ($pengurus as $p) { $current[$p['jabatan']] = $p; }
$seksiList = [];
foreach ($pengurus as $p) { if ($p['jabatan'] === 'Koordinator Seksi') $seksiList[] = $p; }
?>

<div class="animate-fade-in-up max-w-4xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Struktur Organisasi</h1>
            <p class="text-sm text-gray-500 mt-0.5">Susunan pengurus aktif OSIS.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= base_url('struktur/bagan') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                <i data-lucide="network" class="w-4 h-4"></i> Bagan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <?php
        $cards = [
            ['label' => 'Ketua', 'icon' => 'crown', 'p' => $current['Ketua'] ?? null, 'color' => 'from-red-500 to-rose-600'],
            ['label' => 'Wakil Ketua', 'icon' => 'user-check', 'p' => $current['Wakil Ketua'] ?? null, 'color' => 'from-orange-500 to-amber-600'],
            ['label' => 'Sekretaris', 'icon' => 'clipboard', 'p' => $current['Sekretaris'] ?? null, 'color' => 'from-sky-500 to-blue-600'],
            ['label' => 'Bendahara', 'icon' => 'wallet', 'p' => $current['Bendahara'] ?? null, 'color' => 'from-emerald-500 to-teal-600'],
        ];
        foreach ($cards as $c):
        ?>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center">
                <div class="w-10 h-10 mx-auto rounded-xl bg-gradient-to-br <?= e($c['color']) ?> flex items-center justify-center text-white shadow-md mb-3">
                    <i data-lucide="<?= e($c['icon']) ?>" class="w-5 h-5"></i>
                </div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider"><?= e($c['label']) ?></p>
                <p class="text-sm font-bold text-gray-800 mt-1 line-clamp-2">
                    <?= $c['p'] ? e($c['p']['nama']) : '<span class="text-gray-300 font-normal">Belum diisi</span>' ?>
                </p>
                <?php if ($c['p']): ?>
                    <p class="text-[11px] text-gray-400 mt-0.5"><?= e($c['p']['kelas'] ?? '') ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6 mb-6">
        <div class="flex items-center gap-2 mb-1">
            <i data-lucide="users" class="w-4 h-4 text-red-600"></i>
            <h2 class="font-semibold text-gray-800">Koordinator Seksi</h2>
            <span class="badge bg-gray-100 text-gray-600"><?= count($seksiList) ?> orang</span>
        </div>
        <?php if ($seksiList): ?>
            <div class="flex flex-wrap gap-2 mt-3">
                <?php foreach ($seksiList as $s): ?>
                    <span class="inline-flex items-center gap-2 rounded-xl bg-red-50 text-red-700 px-3 py-1.5 text-sm font-medium">
                        <i data-lucide="user" class="w-3.5 h-3.5"></i>
                        <?= e($s['nama']) ?>
                        <span class="text-[11px] text-red-400 font-normal"><?= e($s['divisi'] ?: $s['kelas'] ?? '') ?></span>
                    </span>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-sm text-gray-400 mt-2">Belum ada koordinator seksi.</p>
        <?php endif; ?>
    </div>

    <?php if ($canEdit): ?>
        <form method="POST" action="<?= base_url('struktur/simpan') ?>" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
            <?= csrf_field() ?>
            <h2 class="font-semibold text-gray-800 mb-1 flex items-center gap-2">
                <i data-lucide="edit-3" class="w-4 h-4 text-red-600"></i>
                Atur Susunan Pengurus
            </h2>
            <p class="text-xs text-gray-400 mb-5">Pilih anggota untuk menempati jabatan inti dan koordinator seksi.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php foreach ($jabatanMap as $field => $jabatan): ?>
                    <div>
                        <label for="<?= e($field) ?>" class="block text-sm font-medium text-gray-700 mb-1.5"><?= e($jabatan) ?></label>
                        <select id="<?= e($field) ?>" name="<?= e($field) ?>" class="w-full rounded-xl border border-gray-300 bg-white py-2.5 pl-4 pr-9 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition appearance-none bg-no-repeat bg-[right_0.75rem_center] bg-[length:14px_14px]" style="background-image:url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><polyline points=%226 9 12 15 18 9%22/></svg>')">
                            <option value="">Pilih anggota</option>
                            <?php foreach ($anggotaList as $a): ?>
                                <option value="<?= (int)$a['id'] ?>" <?= isset($current[$jabatan]) && (int)$current[$jabatan]['id'] === (int)$a['id'] ? 'selected' : '' ?>><?= e($a['nama']) ?> (<?= e($a['kelas'] ?: '-') ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endforeach; ?>
                <div class="sm:col-span-2">
                    <label for="seksi" class="block text-sm font-medium text-gray-700 mb-1.5">Koordinator Seksi <span class="text-xs text-gray-400 font-normal">(tahan Ctrl/Cmd untuk memilih lebih dari satu)</span></label>
                    <select id="seksi" name="seksi[]" multiple size="6" class="w-full rounded-xl border border-gray-300 bg-white py-2 pl-4 pr-4 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
                        <?php foreach ($anggotaList as $a): ?>
                            <option value="<?= (int)$a['id'] ?>"
                                <?php foreach ($seksiList as $s) { if ((int)$s['id'] === (int)$a['id']) { echo 'selected'; break; } } ?>
                            ><?= e($a['nama']) ?> (<?= e($a['divisi'] ?: $a['kelas'] ?: '-') ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">Simpan Struktur</button>
            </div>
        </form>
    <?php endif; ?>
</div>
