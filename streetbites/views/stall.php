<?php
defined('SB_ROOT') || exit;
/* Dashboard template (index.php fills the numbers). */
$admin = Auth::check();
$steps = ['Ordered', 'Preparing', 'Shipped', 'Delivered'];
$reached = ['Not shipped' => 0, 'Preparing' => 1, 'Shipped' => 2, 'Delivered' => 3];
$unpaidTotal = $sales - $collected;
$customers = (int) Database::scalar('SELECT COUNT(*) FROM CUSTOMER');
?>
<section class="headline">
    <div>
        <p class="kicker">StreetBites · today is <?= Html::e(date('D, M j')) ?></p>
        <h1 class="mega">The Stall</h1>
        <p class="lead">Every number here comes straight from the MySQL tables.</p>
    </div>
    <?php if ($admin): ?>
        <button class="btn btn-pink btn-big" data-form="order" data-title="New order" data-record="<?= Html::record(['order_date' => date('Y-m-d')]) ?>">+ New order</button>
    <?php endif; ?>
</section>

<?php if (!$admin): ?>
    <aside class="bubble">
        <b>Hi there!</b> This is a student project for <i>Fundamentals of Database Systems</i>. A street food stall's
        order sheet was normalized to 3NF: categories, items, addresses, customers, orders, order details, shipments and
        payments. Look around all you want. Only the admin can change records.
    </aside>
<?php endif; ?>

<section class="bento" aria-label="Summary">
    <article class="tile tile-sales">
        <p class="tile-label">Sales</p>
        <p class="tile-number"><?= Html::e(Html::peso($sales)) ?></p>
        <p class="tile-note"><?= Html::e(Html::plural($orders, 'order', 'orders')) ?> · average <?= Html::e(Html::peso($orders ? $sales / $orders : 0)) ?></p>
        <span class="tile-burst" aria-hidden="true">★</span>
    </article>
    <article class="tile tile-collected">
        <p class="tile-label">Collected</p>
        <p class="tile-number small"><?= Html::e(Html::peso($collected)) ?></p>
        <p class="tile-note">payments marked Paid</p>
    </article>
    <article class="tile tile-unpaid">
        <p class="tile-label">Unpaid</p>
        <p class="tile-number small"><?= Html::e(Html::peso($unpaidTotal)) ?></p>
        <p class="tile-note"><?= Html::e(Html::plural(count($unpaid), 'order', 'orders')) ?> still owing</p>
    </article>
    <article class="tile tile-sold">
        <p class="tile-label">Items sold</p>
        <p class="tile-number small"><?= $itemsSold ?></p>
        <p class="tile-note">pieces in order details</p>
    </article>
    <article class="tile tile-people">
        <p class="tile-label">Customers</p>
        <p class="tile-number small"><?= $customers ?></p>
        <p class="tile-note">with an address on file</p>
    </article>
</section>

<div class="duo">
    <section class="panel">
        <header class="panel-head">
            <h2 class="panel-title">Order tracker</h2>
            <a class="link" href="orders.php">All orders →</a>
        </header>
        <ol class="tracker">
            <?php foreach ($tracker as $t): ?>
                <?php $at = $reached[$t['stage']] ?? 0; $owing = (float) $t['total_amount'] - (float) $t['paid']; ?>
                <li>
                    <a class="tracker-name" href="order.php?id=<?= (int) $t['order_id'] ?>">
                        <b>#<?= (int) $t['order_id'] ?></b> <?= Html::e($t['cust_name']) ?>
                    </a>
                    <span class="tracker-money <?= $owing > 0 ? 'owing' : '' ?>"><?= $owing > 0 ? 'owes ' . Html::e(Html::peso($owing)) : 'paid' ?></span>
                    <span class="steps" role="img" aria-label="<?= Html::e($steps[$at]) ?>">
                        <?php foreach ($steps as $n => $step): ?>
                            <span class="step<?= $n <= $at ? ' on' : '' ?>"><?= Html::e($step) ?></span>
                        <?php endforeach; ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <section class="panel">
        <header class="panel-head"><h2 class="panel-title">Hall of fame</h2><a class="link" href="items.php">All items →</a></header>
        <ol class="fame">
            <?php foreach ($fame as $rank => $f): ?>
                <li>
                    <span class="medal medal-<?= $rank + 1 ?>"><?= $rank + 1 ?></span>
                    <span class="fame-name"><?= Html::e($f['item_name']) ?><small><?= Html::e($f['category_name']) ?></small></span>
                    <span class="fame-sold"><?= (int) $f['sold'] ?> sold</span>
                    <span class="fame-money"><?= Html::e(Html::peso($f['earned'])) ?></span>
                </li>
            <?php endforeach; ?>
        </ol>
        <?php if (!$fame): ?><p class="empty">Nothing sold yet.</p><?php endif; ?>
    </section>
</div>

<div class="duo">
    <section class="panel">
        <header class="panel-head"><h2 class="panel-title">Sales per day</h2><span class="muted">last <?= count($days) ?> days with orders</span></header>
        <?php $best = max(array_merge([1.0], array_map('floatval', array_column($days, 'sales')))); ?>
        <ul class="columns">
            <?php foreach ($days as $d): ?>
                <li title="<?= Html::e(Html::date($d['order_date']) . ': ' . Html::peso($d['sales']) . ', ' . Html::plural((int) $d['orders'], 'order', 'orders')) ?>">
                    <span class="col-value"><?= Html::e(Html::peso($d['sales'])) ?></span>
                    <span class="col-bar" style="--h: <?= round($d['sales'] / $best, 3) ?>"></span>
                    <span class="col-day"><?= Html::e(Html::date($d['order_date'], 'M j')) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="panel">
        <header class="panel-head"><h2 class="panel-title">Still owing</h2><a class="link" href="payments.php">Payments →</a></header>
        <ul class="owing-list">
            <?php foreach ($unpaid as $u): ?>
                <li>
                    <a href="order.php?id=<?= (int) $u['order_id'] ?>"><b>#<?= (int) $u['order_id'] ?></b> <?= Html::e($u['cust_name']) ?></a>
                    <span class="muted">paid <?= Html::e(Html::peso($u['paid'])) ?> of <?= Html::e(Html::peso($u['total_amount'])) ?></span>
                    <strong class="owing-amount"><?= Html::e(Html::peso($u['balance'])) ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if (!$unpaid): ?><p class="empty">Everyone has paid. Nice!</p><?php endif; ?>
    </section>
</div>
