<?php
defined('SB_ROOT') || exit;
/* The frame around every page: top bar, menu, "now serving" ticker, message, footer and the pop-up. */
$menu = [
    'stall' => ['index.php', 'The Stall'],
    'orders' => ['orders.php', 'Orders'],
    'items' => ['items.php', 'Items'],
    'customers' => ['customers.php', 'Customers'],
    'payments' => ['payments.php', 'Payments'],
    'shipments' => ['shipments.php', 'Shipments'],
];
$admin = Auth::check();
$ticker = Choices::ticker();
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
<body>
<header class="topbar">
    <div class="topbar-in">
        <a class="logo" href="index.php" aria-label="StreetBites home">
            <span class="logo-sticker">Street<span>Bites</span></span>
            <span class="logo-star" aria-hidden="true">★</span>
        </a>
        <nav class="menu" aria-label="Main menu">
            <?php foreach ($menu as $key => [$href, $label]): ?>
                <a href="<?= $href ?>"<?= ($nav ?? '') === $key ? ' aria-current="page"' : '' ?>><?= Html::e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="who">
            <?php if ($admin): ?>
                <span class="who-chip">● <?= Html::e(Auth::user()) ?></span>
                <form method="post" action="logout.php">
                    <input type="hidden" name="_token" value="<?= Html::e(Auth::token()) ?>">
                    <button class="btn btn-white btn-sm" type="submit">Log out</button>
                </form>
            <?php else: ?>
                <a class="btn btn-black btn-sm" href="login.php">Admin login</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php if ($ticker): ?>
    <div class="ticker" aria-label="Latest orders">
        <div class="ticker-track">
            <?php for ($copy = 0; $copy < 2; $copy++): ?>
                <span class="ticker-set"<?= $copy ? ' aria-hidden="true"' : '' ?>>
                    <?php foreach ($ticker as $t): ?>
                        <span>★ #<?= (int) $t['order_id'] ?> <?= Html::e($t['cust_name']) ?> · <?= Html::e(Html::peso($t['total_amount'])) ?> · <?= Html::e($t['stage']) ?></span>
                    <?php endforeach; ?>
                </span>
            <?php endfor; ?>
        </div>
    </div>
<?php endif; ?>

<main class="wrap">
    <?php if ($flash): ?>
        <p class="toast toast-<?= Html::e($flash['type']) ?>" role="status"><?= Html::e($flash['text']) ?></p>
    <?php endif; ?>
    <?= $content ?>
</main>

<footer class="footer">
    <span class="footer-logo">StreetBites</span>
    <span>Order System · Fundamentals of Database Systems project</span>
    <span>MySQL database: <?= Html::e($config['db_name']) ?> · 8 tables in 3NF</span>
</footer>

<!-- One pop-up for every form. assets/sb.js copies a <template> from views/forms/ into it. -->
<dialog class="modal" id="sticker-modal" aria-labelledby="modal-title">
    <div class="modal-card">
        <button type="button" class="modal-x" data-close aria-label="Close">×</button>
        <h2 class="modal-title" id="modal-title"></h2>
        <p class="modal-alert" role="alert" hidden></p>
        <div class="modal-body"></div>
    </div>
</dialog>
<?php
if ($admin) {
    foreach ($forms ?? [] as $form) {
        require SB_ROOT . '/views/forms/' . $form . '.php';
    }
    require SB_ROOT . '/views/forms/confirm.php';
}
?>
<script src="<?= Html::e(Html::asset('sb.js')) ?>"></script>
</body>
</html>
