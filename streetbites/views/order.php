<?php
defined('SB_ROOT') || exit;
/* One order: items, payments, shipment. */
$admin = Auth::check();
$id = (int) $order['order_id'];
$steps = ['Preparing', 'Shipped', 'Delivered'];
$owing = (float) $order['total_amount'] - $paid;
?>
<p class="back"><a class="link" href="orders.php">← All orders</a></p>

<section class="headline">
    <div>
        <p class="kicker"><?= Html::e(Html::date($order['order_date'], 'l, F j, Y')) ?></p>
        <h1 class="mega">Order #<?= $id ?></h1>
        <p class="lead"><b><?= Html::e($order['cust_name']) ?></b> · <?= Html::e($order['add_type']) ?>:
            <?= Html::e($order['street']) ?>, <?= Html::e($order['city']) ?> <?= Html::e($order['zip_code']) ?></p>
    </div>
    <?php if ($admin): ?>
        <div class="head-buttons">
            <button class="btn btn-white" data-form="order" data-title="Edit order #<?= $id ?>"
                    data-record="<?= Html::record(['id' => $id, 'cust_id' => $order['cust_id'], 'order_date' => $order['order_date']]) ?>">Edit order</button>
            <?php if (!$details && !$payments && !$shipment): ?>
                <button class="btn btn-white" data-delete="order" data-id="<?= $id ?>" data-question="Delete order #<?= $id ?>? It has no items, payments or shipment.">Delete</button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<div class="order-grid">
    <section class="panel receipt-panel">
        <header class="panel-head">
            <h2 class="panel-title">What they ordered</h2>
            <?php if ($admin && !$locked): ?>
                <button class="btn btn-yellow btn-sm" data-form="detail" data-title="Add an item" data-record="<?= Html::record(['order_id' => $id, 'quantity' => 1]) ?>">+ Add item</button>
            <?php endif; ?>
        </header>
        <div class="table-scroll">
        <table class="chunky">
            <thead><tr><th scope="col">Item</th><th scope="col" class="num">Qty</th><th scope="col" class="num">Each</th><th scope="col" class="num">Subtotal</th>
                <?php if ($admin && !$locked): ?><th scope="col"><span class="sr-only">Change</span></th><?php endif; ?></tr></thead>
            <tbody>
            <?php foreach ($details as $d): ?>
                <tr>
                    <td><b><?= Html::e($d['item_name']) ?></b> <small class="muted"><?= Html::e($d['category_name']) ?></small></td>
                    <td class="num"><?= (int) $d['quantity'] ?></td>
                    <td class="num"><?= Html::e(Html::peso($d['subtotal'] / max(1, (int) $d['quantity']))) ?></td>
                    <td class="num"><?= Html::e(Html::peso($d['subtotal'])) ?></td>
                    <?php if ($admin && !$locked): ?>
                        <td class="tools">
                            <button class="tool" data-form="detail" data-title="Change item"
                                    data-record="<?= Html::record(['id' => $d['order_detail_id'], 'order_id' => $id, 'item_id' => $d['item_id'], 'quantity' => $d['quantity'],
                                        'unit' => round($d['subtotal'] / max(1, (int) $d['quantity']), 2)]) ?>">Edit</button>
                            <button class="tool tool-red" data-delete="detail" data-id="<?= (int) $d['order_detail_id'] ?>"
                                    data-question="Remove <?= Html::e($d['item_name']) ?> from order #<?= $id ?>?">Remove</button>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$details): ?><tr><td colspan="5" class="empty">No items yet.</td></tr><?php endif; ?>
            </tbody>
            <tfoot><tr><th scope="row" colspan="3">Total</th><td class="num total"><?= Html::e(Html::peso($order['total_amount'])) ?></td>
                <?php if ($admin && !$locked): ?><td></td><?php endif; ?></tr></tfoot>
        </table>
        </div>
        <?php if ($locked): ?><p class="note">🔒 <?= Html::e($locked) ?></p><?php endif; ?>
        <p class="note">The total is added up by the website from the subtotals. Subtotal = quantity × the price when the item was added.</p>
    </section>

    <div class="side">
        <section class="panel">
            <header class="panel-head"><h2 class="panel-title">Payment</h2></header>
            <div class="money-pair">
                <p><span>Paid</span><b><?= Html::e(Html::peso($paid)) ?></b></p>
                <p class="<?= $owing > 0 ? 'owing' : '' ?>"><span>Still owing</span><b><?= Html::e(Html::peso($owing)) ?></b></p>
            </div>
            <ul class="mini">
                <?php foreach ($payments as $p): ?>
                    <li>
                        <span><b><?= Html::e(Html::peso($p['amount'])) ?></b> <?= Html::e($p['payment_method']) ?>
                            <small class="muted"><?= Html::e($p['payment_date'] ? Html::date($p['payment_date']) : 'no date yet') ?></small></span>
                        <?= Html::badge($p['status']) ?>
                        <?php if ($admin): ?>
                            <span class="tools">
                                <button class="tool" data-form="payment" data-title="Edit payment"
                                        data-record="<?= Html::record(['id' => $p['payment_id'], 'order_id' => $id, 'payment_method' => $p['payment_method'],
                                            'status' => $p['status'], 'amount' => $p['amount'], 'payment_date' => $p['payment_date']]) ?>">Edit</button>
                                <button class="tool tool-red" data-delete="payment" data-id="<?= (int) $p['payment_id'] ?>" data-question="Delete this <?= Html::e(Html::peso($p['amount'])) ?> payment?">Delete</button>
                            </span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php if ($admin && $leftToPay > 0): ?>
                <button class="btn btn-yellow btn-sm" data-form="payment" data-title="Take a payment"
                        data-record="<?= Html::record(['order_id' => $id, 'amount' => number_format($leftToPay, 2, '.', ''), 'status' => 'Paid',
                            'payment_method' => 'Cash', 'payment_date' => date('Y-m-d')]) ?>">+ Take payment</button>
            <?php elseif ($admin && $owing > 0): ?>
                <p class="note">A Pending payment covers the rest. Edit it to Paid when the money comes in.</p>
            <?php endif; ?>
        </section>

        <section class="panel">
            <header class="panel-head"><h2 class="panel-title">Shipment</h2></header>
            <?php if ($shipment): ?>
                <?php $at = array_search($shipment['status'], $steps, true); ?>
                <div class="steps steps-big" role="img" aria-label="<?= Html::e($shipment['status']) ?>">
                    <?php foreach ($steps as $n => $step): ?><span class="step<?= $n <= $at ? ' on' : '' ?>"><?= Html::e($step) ?></span><?php endforeach; ?>
                </div>
                <p>Tracking <code><?= Html::e($shipment['tracking_no'] ?? '—') ?></code></p>
                <p class="muted">Shipped <?= Html::e(Html::date($shipment['ship_date']) ?: '—') ?> · Delivered <?= Html::e(Html::date($shipment['delivery_date']) ?: '—') ?></p>
                <?php if ($admin): ?>
                    <div class="head-buttons">
                        <button class="btn btn-yellow btn-sm" data-form="shipment" data-title="Update shipment"
                                data-record="<?= Html::record(['id' => $shipment['shipment_id'], 'order_id' => $id, 'status' => $shipment['status'],
                                    'ship_date' => $shipment['ship_date'], 'delivery_date' => $shipment['delivery_date'], 'tracking_no' => $shipment['tracking_no']]) ?>">Update</button>
                        <button class="btn btn-white btn-sm" data-delete="shipment" data-id="<?= (int) $shipment['shipment_id'] ?>" data-question="Delete the shipment of order #<?= $id ?>?">Delete</button>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p class="muted">Not shipped yet.</p>
                <?php if ($admin && $details): ?>
                    <button class="btn btn-yellow btn-sm" data-form="shipment" data-title="Start shipment" data-record="<?= Html::record(['order_id' => $id, 'status' => 'Preparing']) ?>">+ Start shipment</button>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </div>
</div>
