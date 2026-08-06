<?php
$isEdit = $program !== null;
$action = $isEdit ? base_url('program/update/' . $program['id']) : base_url('program/store');
$errors = form_errors() ?: ($errors ?? []);
$v = function ($key, $default = '') use ($program) {
    return old($key, $program[$key] ?? $default);
};
?>

<div class="animate-fade-in-up max-w-4xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900"><?= $isEdit ? 'Edit Program Kerja' : 'Tambah Program Kerja' ?></h1>
            <p class="text-sm text-gray-500 mt-0.5"><?= $isEdit ? 'Perbarui informasi program kerja.' : 'Buat program kerja baru.' ?></p>
        </div>
        <a href="<?= base_url('program') ?>" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Kembali</a>
    </div>

    <form method="POST" action="<?= e($action) ?>">
        <?= csrf_field() ?>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="clipboard-list" class="w-4 h-4 text-red-600"></i>
                Informasi Program
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php
                echo partial('partials/form_input', ['name' => 'nama_program', 'value' => $v('nama_program'), 'errors' => $errors, 'required' => true, 'placeholder' => 'Nama program kerja']);
                echo partial('partials/form_select', ['name' => 'divisi', 'value' => $v('divisi'), 'errors' => $errors, 'required' => true, 'options' => daftar_divisi()]);
                ?>
                <div>
                    <label for="penanggung_jawab" class="block text-sm font-medium text-gray-700 mb-1.5">Penanggung Jawab</label>
                    <select id="penanggung_jawab" name="penanggung_jawab" class="w-full rounded-xl border border-gray-300 bg-white py-2.5 pl-4 pr-9 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition appearance-none bg-no-repeat bg-[right_0.75rem_center] bg-[length:14px_14px]" style="background-image:url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><polyline points=%226 9 12 15 18 9%22/></svg>')">
                        <option value="">Pilih penanggung jawab</option>
                        <?php foreach ($anggotaList as $a): ?>
                            <option value="<?= e($a['nama']) ?>" <?= $v('penanggung_jawab') === $a['nama'] ? 'selected' : '' ?>><?= e($a['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="progress" class="block text-sm font-medium text-gray-700 mb-1.5">Progress (%)</label>
                    <div class="flex items-center gap-3">
                        <input type="range" id="progress" name="progress" min="0" max="100" value="<?= (int)$v('progress', 0) ?>" oninput="document.getElementById('progressVal').textContent = this.value + '%'" class="w-full accent-red-600">
                        <span id="progressVal" class="text-sm font-semibold text-gray-700 w-12 text-right"><?= (int)$v('progress', 0) ?>%</span>
                    </div>
                </div>
                <?php
                echo partial('partials/form_input', ['name' => 'tanggal_mulai', 'value' => $v('tanggal_mulai'), 'errors' => $errors, 'type' => 'date', 'label' => 'Tanggal Mulai']);
                echo partial('partials/form_input', ['name' => 'tanggal_selesai', 'value' => $v('tanggal_selesai'), 'errors' => $errors, 'type' => 'date', 'label' => 'Tanggal Selesai']);
                echo partial('partials/form_select', ['name' => 'status', 'value' => $v('status', 'Perencanaan'), 'errors' => $errors, 'required' => true, 'options' => daftar_status_program()]);
                echo partial('partials/form_input', ['name' => 'target', 'value' => $v('target'), 'errors' => $errors, 'placeholder' => 'Contoh: 300 peserta']);
                ?>
            </div>

            <div class="mt-4">
                <?= partial('partials/form_textarea', ['name' => 'deskripsi', 'value' => $v('deskripsi'), 'errors' => $errors, 'placeholder' => 'Deskripsi program kerja', 'rows' => 4]) ?>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6">
            <a href="<?= base_url('program') ?>" class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Program' ?>
            </button>
        </div>
    </form>
</div>
