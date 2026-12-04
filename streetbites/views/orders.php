<?php
defined('SB_ROOT') || exit;
$admin = Auth::check();
$filters = ['all' => ['All', $all]];
foreach ($stages as $s) {
    $filters[$s] = [$s, $counts[$s]];
}
$filters['unpaid'] = ['Unpaid', $counts['unpaid']];
?>
<section class="headline">
    <div>
        <h1 class="mega">Orders</h1>
        <p class="lead">Who ordered, when, and where the food is now. Click an order to open it.</p>
    </div>
    <?php if ($admin): ?>
        <button class="btn btn-pink btn-big" data-form="order" data-title="New order" data-record="<?= Html::record(['order_date' => date('Y-m-d')]) ?>">+ New order</button>
    <?php endif; ?>
</section>

<div class="filters">
    <nav class="pills" aria-label="Show">
        <?php foreach ($filters as $key => [$label, $n]): ?>
            <a href="orders.php?show=<?= urlencode((string) $key) ?>"<?= $show === $key ? ' aria-current="true"' : '' ?>><?= Html::e($label) ?> <b><?= $n ?></b></a>
        <?php endforeach; ?>
    </nav>
    <input class="search" type="search" placeholder="Search orders…" aria-label="Search orders" data-filter="#order-rows">
</div>

<div class="rows" id="order-rows">
    <?php foreach ($orders as $o): ?>
        <?php $owing = (float) $o['total_amount'] - (float) $o['paid']; ?>
        <a class="row-card" href="order.php?id=<?= (int) $o['order_id'] ?>"
           data-text="<?= Html::e(strtolower("#{$o['order_id']} {$o['cust_name']} {$o['city']} {$o['stage']}")) ?>">
            <span class="row-id">#<?= (int) $o['order_id'] ?></span>
            <span class="row-main"><b><?= Html::e($o['cust_name']) ?></b><small><?= Html::e($o['city']) ?> · <?= Html::e(Html::date($o['order_date'])) ?></small></span>
            <span class="row-pieces"><?= Html::e(Html::plural((int) $o['pieces'], 'piece', 'pieces')) ?></span>
            <?= Html::badge($o['stage']) ?>
            <span class="row-money"><b><?= Html::e(Html::peso($o['total_amount'])) ?></b>
                <small class="<?= $owing > 0 ? 'owing' : 'settled' ?>"><?= $owing > 0 ? 'owes ' . Html::e(Html::peso($owing)) : 'paid' ?></small></span>
        </a>
    <?php endforeach; ?>
</div>
<p class="empty" data-empty="#order-rows"<?= $orders ? ' hidden' : '' ?>>No orders here.</p>
