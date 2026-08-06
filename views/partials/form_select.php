<?php
/**
 * Partial Input Select.
 * Parameter: $name, $label, $value, $errors, $options (array), $placeholder, $required
 */
$name = $name ?? '';
$label = $label ?? ucwords(str_replace('_', ' ', $name));
$value = $value ?? '';
$errors = $errors ?? [];
$options = $options ?? [];
$placeholder = $placeholder ?? '';
$required = $required ?? false;
$error = $errors[$name] ?? null;
?>

<div>
    <label for="<?= e($name) ?>" class="block text-sm font-medium text-gray-700 mb-1.5">
        <?= e($label) ?><?php if ($required): ?> <span class="text-red-600">*</span><?php endif; ?>
    </label>
    <select id="<?= e($name) ?>" name="<?= e($name) ?>" <?= $required ? 'required' : '' ?>
            class="w-full rounded-xl border <?= $error ? 'border-red-400' : 'border-gray-300' ?> bg-white py-2.5 pl-4 pr-9 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-red-500/30 focus:border-red-500 transition appearance-none bg-no-repeat bg-[right_0.75rem_center] bg-[length:14px_14px]"
            style="background-image:url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><polyline points=%226 9 12 15 18 9%22/></svg>')">
        <option value=""><?= e($placeholder ?: 'Pilih ' . strtolower($label)) ?></option>
        <?php foreach ($options as $key => $opt): ?>
            <option value="<?= e(is_int($key) ? $opt : $key) ?>" <?= (string)$value === (string)(is_int($key) ? $opt : $key) ? 'selected' : '' ?>>
                <?= e($opt) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if ($error): ?>
        <p class="mt-1 text-xs text-red-600"><?= e($error) ?></p>
    <?php endif; ?>
</div>
