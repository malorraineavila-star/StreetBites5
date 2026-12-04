<?php
defined('SB_ROOT') || exit;
$admin = Auth::check();
$steps = ['Preparing', 'Shipped', 'Delivered'];
?>
<section class="headline">
    <div>
        <h1 class="mega">Shipments</h1>
        <p class="lead">One shipment per order: Preparing → Shipped → Delivered.</p>
    </div>
    <?php if ($admin): ?>
        <button class="btn btn-pink btn-big" data-form="shipment" data-title="Start a shipment" data-record="<?= Html::record(['status' => 'Preparing']) ?>">+ Shipment</button>
    <?php endif; ?>
</section>

<?php if ($waiting): ?>
    <section class="waiting">
        <h2 class="panel-title">Waiting to ship</h2>
        <?php foreach ($waiting as $w): ?>
            <a class="cat-sticker cat-yellow" href="order.php?id=<?= (int) $w['order_id'] ?>">#<?= (int) $w['order_id'] ?> <?= Html::e($w['cust_name']) ?> · <?= Html::e(Html::peso($w['total_amount'])) ?></a>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<div class="ship-grid">
    <?php foreach ($shipments as $s): ?>
        <?php $at = array_search($s['status'], $steps, true); ?>
        <article class="ship-card ship-<?= Html::e(strtolower($s['status'])) ?>">
            <header>
                <a class="ship-order" href="order.php?id=<?= (int) $s['order_id'] ?>">#<?= (int) $s['order_id'] ?></a>
                <code><?= Html::e($s['tracking_no'] ?? 'no tracking no.') ?></code>
            </header>
            <p><b><?= Html::e($s['cust_name']) ?></b><br><span class="muted"><?= Html::e($s['street']) ?>, <?= Html::e($s['city']) ?></span></p>
            <div class="steps" role="img" aria-label="<?= Html::e($s['status']) ?>">
                <?php foreach ($steps as $n => $step): ?><span class="step<?= $n <= $at ? ' on' : '' ?>"><?= Html::e($step) ?></span><?php endforeach; ?>
            </div>
            <p class="muted">Shipped <?= Html::e(Html::date($s['ship_date'], 'M j') ?: '—') ?> · Delivered <?= Html::e(Html::date($s['delivery_date'], 'M j') ?: '—') ?></p>
            <?php if ($admin): ?>
                <div class="tools">
                    <button class="tool" data-form="shipment" data-title="Update shipment"
                            data-record="<?= Html::record(['id' => $s['shipment_id'], 'order_id' => $s['order_id'], 'status' => $s['status'],
                                'ship_date' => $s['ship_date'], 'delivery_date' => $s['delivery_date'], 'tracking_no' => $s['tracking_no']]) ?>">Update</button>
                    <button class="tool tool-red" data-delete="shipment" data-id="<?= (int) $s['shipment_id'] ?>" data-question="Delete the shipment of order #<?= (int) $s['order_id'] ?>?">Delete</button>
                </div>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
<?php if (!$shipments): ?><p class="empty">No shipments yet.</p><?php endif; ?>
