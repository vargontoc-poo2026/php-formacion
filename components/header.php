<?php
$title = trim($props['title'] ?? '');
$styles = $props['styles'] ?? [];
$scripts = $props['scripts'] ?? [];
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123345">
    <title><?= e($title !== '' ? $title : 'Multi-App PHP') ?></title>
    <?php foreach ($styles as $style): ?>
        <link rel="stylesheet" href="<?= e(asset('/styles' . $style)) ?>">
    <?php endforeach; ?>
    <?php foreach ($scripts as $script): ?>
        <script src="<?= e(asset('/scripts' . $script)) ?>" defer></script>
    <?php endforeach; ?>
</head>
