<?php
/**
 * Kartu Statistik Dashboard.
 * Parameter: $icon, $label, $value, $color (hex), $href, $suffix
 */
$icon = $icon ?? 'chart-bar';
$label = $label ?? '';
$value = $value ?? '0';
$color = $color ?? '#DC2626';
$href = $href ?? null;
$suffix = $suffix ?? '';
?>

<?php $cardTag = $href ? 'a' : 'div'; ?>
<<?= $cardTag ?> <?= $href ? 'href="' . e(base_url($href)) . '"' : '' ?>
       class="group relative bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 overflow-hidden <?= $href ? 'block cursor-pointer' : '' ?>">
    <div class="absolute right-0 top-0 w-24 h-24 -mr-8 -mt-8 rounded-full opacity-[0.06] group-hover:opacity-10 transition" style="background: <?= e($color) ?>;"></div>
    <div class="flex items-start justify-between">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center shadow-sm" style="background: <?= e($color) ?>10;">
            <i data-lucide="<?= e($icon) ?>" class="w-6 h-6" style="color: <?= e($color) ?>;"></i>
        </div>
    </div>
    <p class="mt-4 text-2xl font-bold text-gray-900"><?= e($value) ?><?php if ($suffix): ?><span class="text-sm font-semibold text-gray-400 ml-1"><?= e($suffix) ?></span><?php endif; ?></p>
    <p class="mt-0.5 text-sm text-gray-500"><?= e($label) ?></p>
    <?php if ($href): ?>
        <span class="inline-flex items-center gap-1 mt-3 text-xs font-semibold transition" style="color: <?= e($color) ?>;">
            Lihat Detail
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </span>
    <?php endif; ?>
</<?= $cardTag ?>>
