<?php
defined('SB_ROOT') || exit;
/* Frame for the login, password and error pages. */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::e($title) ?> — StreetBites</title>
    <link rel="icon" href="<?= Html::e(Html::asset('logo.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= Html::e(Html::asset('sb.css')) ?>">
</head>
<body class="bare">
<main class="bare-wrap">
    <?= $content ?>
</main>
<script src="<?= Html::e(Html::asset('sb.js')) ?>"></script>
</body>
</html>
