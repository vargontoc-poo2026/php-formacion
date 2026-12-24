<?php
$name = $props['name'] ?? '';
$label = $props['label'] ?? '';
$value = (string) ($props['value'] ?? '');
$error = $props['error'] ?? '';
$class = $props['class'] ?? 'form-group';
$rows = (int) ($props['rows'] ?? 3);
$required = !empty($props['required']);
$maxlength = $props['maxlength'] ?? null;
$placeholder = (string) ($props['placeholder'] ?? '');
?>
<div class="<?= e($class) ?>">
    <?php if ($error !== ''): ?>
        <span class="error"><?= e($error) ?></span>
    <?php endif; ?>
    <label for="<?= e($name) ?>"><?= e($label) ?></label>
    <textarea
        id="<?= e($name) ?>"
        name="<?= e($name) ?>"
        rows="<?= $rows ?>"
        <?= $placeholder !== '' ? 'placeholder="' . e($placeholder) . '"' : '' ?>
        <?= $required ? 'required' : '' ?>
        <?= $maxlength !== null ? 'maxlength="' . e((string) $maxlength) . '"' : '' ?>
    ><?= e($value) ?></textarea>
</div>
