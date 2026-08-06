<?php
/**
 * Partial Input Textarea.
 * Parameter: $name, $label, $value, $errors, $placeholder, $required, $rows
 */
$name = $name ?? '';
$label = $label ?? ucwords(str_replace('_', ' ', $name));
$value = $value ?? '';
$errors = $errors ?? [];
$placeholder = $placeholder ?? '';
$required = $required ?? false;
$rows = $rows ?? 3;
$error = $errors[$name] ?? null;
?>

<div>
    <label for="<?= e($name) ?>" class="block text-sm font-medium text-gray-700 mb-1.5">
        <?= e($label) ?><?php if ($required): ?> <span class="text-red-600">*</span><?php endif; ?>
    </label>
    <textarea id="<?= e($name) ?>" name="<?= e($name) ?>" rows="<?= (int)$rows ?>" placeholder="<?= e($placeholder) ?>" <?= $required ? 'required' : '' ?>
              class="w-full rounded-xl border <?= $error ? 'border-red-400' : 'border-gray-300' ?> bg-white py-2.5 px-4 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition"><?= e($value) ?></textarea>
    <?php if ($error): ?>
        <p class="mt-1 text-xs text-red-600"><?= e($error) ?></p>
    <?php endif; ?>
</div>
