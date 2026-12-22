<?php
$name = $props['name'] ?? '';
$label = $props['label'] ?? '';
$value = (string) ($props['value'] ?? '');
$error = $props['error'] ?? '';
$class = $props['class'] ?? 'form-group';
$type = $props['type'] ?? 'text';
$options = $props['options'] ?? [];
$required = !empty($props['required']);
$placeholder = (string) ($props['placeholder'] ?? '');
$min = $props['min'] ?? null;
$max = $props['max'] ?? null;
?>

<?php if ($type === 'radio'): ?>
<div class="<?= e($class) ?>">
    <?php if ($error !== ''): ?>
        <span class="error"><?= e($error) ?></span>
    <?php endif; ?>
    <label><?= e($label) ?></label>
    <div class="radios">
        <?php foreach ($options as $optionValue => $text): ?>
            <label><input type="radio" name="<?= e($name) ?>" value="<?= e((string) $optionValue) ?>" <?= $value === (string) $optionValue ? 'checked' : '' ?>> <?= e($text) ?></label>
        <?php endforeach; ?>
    </div>
</div>

<?php else: ?>
<div class="<?= e($class) ?>">
    <?php if ($error !== ''): ?>
        <span class="error"><?= e($error) ?></span>
    <?php endif; ?>

    <label for="<?= e($name) ?>"><?= e($label) ?></label>
    <input
        type="<?= e($type) ?>"
        id="<?= e($name) ?>"
        name="<?= e($name) ?>"
        value="<?= e($value) ?>"
        <?= $required ? 'required' : '' ?>
        <?= $placeholder !== '' ? 'placeholder="' . e($placeholder) . '"' : '' ?>
        <?= $min !== null ? 'min="' . e((string) $min) . '"' : '' ?>
        <?= $max !== null ? 'max="' . e((string) $max) . '"' : '' ?>
    >
</div>
<?php endif; ?>
