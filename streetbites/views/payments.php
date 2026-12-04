<?php
defined('SB_ROOT') || exit;
$admin = Auth::check();
?>
<section class="headline">
    <div>
        <h1 class="mega">Payments</h1>
        <p class="lead">Cash and e-wallet payments. Only Paid counts as collected.</p>
    </div>
    <?php if ($admin): ?>
        <button class="btn btn-pink btn-big" data-form="payment" data-title="Take a payment"
                data-record="<?= Html::record(['status' => 'Paid', 'payment_method' => 'Cash', 'payment_date' => date('Y-m-d')]) ?>">+ Payment</button>
    <?php endif; ?>
</section>

<div class="stickers-row">
    <p class="mini-sticker mini-teal"><span>Paid</span><b><?= Html::e(Html::peso($totals['Paid'])) ?></b></p>
    <p class="mini-sticker mini-yellow"><span>Pending</span><b><?= Html::e(Html::peso($totals['Pending'])) ?></b></p>
    <input class="search" type="search" placeholder="Search payments…" aria-label="Search payments" data-filter="#payment-rows">
</div>

<section class="panel">
    <div class="table-scroll">
        <table class="chunky">
            <thead><tr><th scope="col">#</th><th scope="col">Order</th><th scope="col">Customer</th><th scope="col">Method</th><th scope="col">Date</th>
                <th scope="col">Status</th><th scope="col" class="num">Amount</th><?php if ($admin): ?><th scope="col"><span class="sr-only">Change</span></th><?php endif; ?></tr></thead>
            <tbody id="payment-rows">
            <?php foreach ($payments as $p): ?>
                <tr data-text="<?= Html::e(strtolower("#{$p['order_id']} {$p['cust_name']} {$p['payment_method']} {$p['status']}")) ?>">
                    <td class="muted"><?= (int) $p['payment_id'] ?></td>
                    <td><a class="link" href="order.php?id=<?= (int) $p['order_id'] ?>">#<?= (int) $p['order_id'] ?></a></td>
                    <td><?= Html::e($p['cust_name']) ?></td>
                    <td><?= Html::e($p['payment_method']) ?></td>
                    <td><?= Html::e(Html::date($p['payment_date']) ?: '—') ?></td>
                    <td><?= Html::badge($p['status']) ?></td>
                    <td class="num"><b><?= Html::e(Html::peso($p['amount'])) ?></b></td>
                    <?php if ($admin): ?>
                        <td class="tools">
                            <button class="tool" data-form="payment" data-title="Edit payment"
                                    data-record="<?= Html::record(['id' => $p['payment_id'], 'order_id' => $p['order_id'], 'payment_method' => $p['payment_method'],
                                        'status' => $p['status'], 'amount' => $p['amount'], 'payment_date' => $p['payment_date']]) ?>">Edit</button>
                            <button class="tool tool-red" data-delete="payment" data-id="<?= (int) $p['payment_id'] ?>" data-question="Delete payment #<?= (int) $p['payment_id'] ?> (<?= Html::e(Html::peso($p['amount'])) ?>)?">Delete</button>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="empty" data-empty="#payment-rows"<?= $payments ? ' hidden' : '' ?>>No payments found.</p>
</section>
