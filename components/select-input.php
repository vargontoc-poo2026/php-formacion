<?php
$name = $props['name'] ?? '';
$label = $props['label'] ?? '';
$value = (string) ($props['value'] ?? '');
$error = $props['error'] ?? '';
$class = $props['class'] ?? 'form-group';
$options = $props['options'] ?? [];
$isNullable = $props['isNullable'] ?? true;
$required = !empty($props['required']);
?>

<div class="<?= e($class) ?>">
    <?php if ($error !== ''): ?>
        <span class="error"><?= e($error) ?></span>
    <?php endif; ?>
    <label for="<?= e($name) ?>"><?= e($label) ?></label>
    <select id="<?= e($name) ?>" name="<?= e($name) ?>" <?= $required ? 'required' : '' ?>>
        <?php if ($isNullable): ?>
            <option value="">--</option>
        <?php endif; ?>
        <?php foreach ($options as $optionValue => $text): ?>
            <option value="<?= e((string) $optionValue) ?>" <?= $value === (string) $optionValue ? 'selected' : '' ?>><?= e($text) ?></option>
        <?php endforeach; ?>
    </select>
</div>
