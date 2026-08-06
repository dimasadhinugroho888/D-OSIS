<?php
/**
 * Partial Empty State.
 * Parameter: $message, $icon, $actionUrl, $actionLabel
 */
$message = $message ?? 'Belum ada data.';
$icon = $icon ?? 'inbox';
$actionUrl = $actionUrl ?? null;
$actionLabel = $actionLabel ?? 'Tambah Data';
?>

<div class="flex flex-col items-center justify-center py-14 text-center">
    <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
        <i data-lucide="<?= e($icon) ?>" class="w-8 h-8 text-gray-400"></i>
    </div>
    <h3 class="text-base font-semibold text-gray-700 mb-1"><?= e($message) ?></h3>
    <p class="text-sm text-gray-400 mb-5">Data belum tersedia. Mulai tambahkan data baru.</p>
    <?php if ($actionUrl): ?>
        <a href="<?= e(base_url($actionUrl)) ?>" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <?= e($actionLabel) ?>
        </a>
    <?php endif; ?>
</div>
