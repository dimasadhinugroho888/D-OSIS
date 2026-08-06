<?php
/**
 * Partial Input Text.
 * Parameter: $name, $label, $value, $errors, $type, $placeholder, $required, $icon
 */
$name = $name ?? '';
$label = $label ?? ucwords(str_replace('_', ' ', $name));
$value = $value ?? '';
$errors = $errors ?? [];
$type = $type ?? 'text';
$placeholder = $placeholder ?? '';
$required = $required ?? false;
$icon = $icon ?? null;
$error = $errors[$name] ?? null;
?>

<div>
    <label for="<?= e($name) ?>" class="block text-sm font-medium text-gray-700 mb-1.5">
        <?= e($label) ?><?php if ($required): ?> <span class="text-red-600">*</span><?php endif; ?>
    </label>
    <div class="relative">
        <?php if ($icon): ?>
            <i data-lucide="<?= e($icon) ?>" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
        <?php endif; ?>
        <input type="<?= e($type) ?>" id="<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($value) ?>"
               placeholder="<?= e($placeholder) ?>" <?= $required ? 'required' : '' ?>
               class="w-full rounded-xl border <?= $error ? 'border-red-400' : 'border-gray-300' ?> bg-white py-2.5 <?= $icon ? 'pl-10' : 'pl-4' ?> pr-4 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition">
    </div>
    <?php if ($error): ?>
        <p class="mt-1 text-xs text-red-600 flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?= e($error) ?>
        </p>
    <?php endif; ?>
</div>
