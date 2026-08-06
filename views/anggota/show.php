<?php
/**
 * Detail Anggota.
 */
$canEdit = can('edit', 'anggota');
$canDelete = can('delete', 'anggota');
$fields = [
    'NIS' => $anggota['nis'],
    'Nama Lengkap' => $anggota['nama'],
    'Jenis Kelamin' => $anggota['jenis_kelamin'],
    'Kelas' => $anggota['kelas'] ?? '-',
    'Jabatan' => $anggota['jabatan'] ?? 'Anggota',
    'Divisi' => $anggota['divisi'] ? (daftar_divisi()[$anggota['divisi']] ?? $anggota['divisi']) : '-',
    'Nomor HP' => $anggota['nomor_hp'] ?? '-',
    'Email' => $anggota['email'] ?? '-',
    'Alamat' => $anggota['alamat'] ?? '-',
    'Periode' => $periode['nama'] ?? '-',
    'Status' => $anggota['status'],
    'Terdaftar' => format_date($anggota['created_at'], true),
];
?>

<div class="animate-fade-in-up max-w-5xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Detail Anggota</h1>
            <p class="text-sm text-gray-500 mt-0.5">Informasi lengkap anggota OSIS.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= base_url('anggota') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                Kembali
            </a>
            <?php if ($canEdit): ?>
                <a href="<?= base_url('anggota/edit/' . $anggota['id']) ?>" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-red-500 px-6 py-8 text-white">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 rounded-2xl overflow-hidden bg-white/20 ring-4 ring-white/20 flex items-center justify-center shrink-0">
                    <?php if ($anggota['foto']): ?>
                        <img src="<?= e(upload_url('anggota', $anggota['foto'])) ?>" alt="<?= e($anggota['nama']) ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <span class="text-3xl font-bold"><?= e(strtoupper(substr($anggota['nama'], 0, 1))) ?></span>
                    <?php endif; ?>
                </div>
                <div>
                    <h2 class="text-xl font-bold"><?= e($anggota['nama']) ?></h2>
                    <p class="text-red-100 text-sm"><?= e($anggota['nis']) ?></p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="badge bg-white/20 text-white ring-1 ring-white/20"><?= e($anggota['jabatan'] ?? 'Anggota') ?></span>
                        <span class="badge <?= e(badge_color($anggota['status'])) ?>"><?= e($anggota['status']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($fields as $label => $val): ?>
                    <div class="rounded-xl border border-gray-100 bg-gray-50/50 p-4">
                        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide"><?= e($label) ?></p>
                        <p class="mt-1 text-sm font-medium text-gray-800"><?= e($val) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
